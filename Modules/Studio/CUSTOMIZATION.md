# Khai báo custom Studio

> Bản nháp G0. Các mục ghi **(đề xuất)** hoặc **(chờ xác nhận)** chưa được thầy duyệt.

- **Mã thay đổi / người phụ trách:** STD-G0. Phan Văn Huỳnh Đức (nhóm trưởng, MF-05); Đỗ Trung Kiên (MF-01, MF-02); Trường Huy (MF-03, MF-04); Lê Duẫn (MF-06); Khiếu Hữu Trung Kiên (MF-07).
- **FR, MF, AC liên quan:** STD-FR-01..07, STD-MF-01..07, STD-AC-01..07.
- **Phần mềm tham khảo:** Odoo 18 Studio, “Models, modules, and apps”: https://www.odoo.com/documentation/18.0/applications/studio/models_modules_apps.html. Các nguồn cho MF-01..04, 06, 07: xem REQUIREMENTS.md mục 11 và 13.
- **Phần giữ nguyên từ nguồn / cần xác nhận:** Export/import của Odoo không chứng minh được khôi phục khi đang chạy mà không mất dữ liệu. Cách rollback ở MF-05 là phần mở rộng của nhóm **(chờ xác nhận)**.
- **Phạm vi đợt này:** Chốt thiết kế. Chưa hiện thực luồng nghiệp vụ nào.

## Thiết kế từng chức năng (đề xuất, người phụ trách xác nhận)

Đường dẫn đều nằm dưới `/modules/studio`. Mọi trang yêu cầu đăng nhập, quyền `access Studio` và kiểm tra quyền ở máy chủ.

### MF-01: Đề xuất trường (Đỗ Kiên)
- **Trang/route:** GET, POST `/fields`: chọn đối tượng, nhập mã, nhãn, kiểu, bắt buộc, mặc định, quyền xem/sửa, Lưu nháp.
- **Dữ liệu:** `studio_fields` (unique theo đối tượng và mã; trạng thái nháp). Kiểu đề xuất: string, text, integer, decimal, boolean, date.
- **Lỗi/kiểm tra (AC-01):** trùng mã, kiểu lạ, đè field hệ thống (`id`, `owner_id`, `is_super_admin`, `permissions`, `deleted_at`), thiếu phương án backfill, không quyền.

### MF-02: Bố cục và xem trước (Đỗ Kiên)
- **Trang/route:** GET, POST `/layouts`; GET `/layouts/{layout}/preview`.
- **Dữ liệu:** `studio_layouts` (thứ tự, nhóm, điều kiện ẩn/hiện, phiên bản nền).
- **Kiểm tra (AC-02):** vai trò hạn chế không thấy dữ liệu bảo vệ; điều kiện trỏ tới trường đã xóa; trường ẩn nhưng bắt buộc.

### MF-03: Quy tắc và tuyến duyệt (Huy)
- **Trang/route:** GET, POST `/rules`; POST `/rules/{rule}/simulate`.
- **Dữ liệu:** `studio_rules` (điều kiện, hành động, người duyệt). Toán tử đề xuất: =, !=, >, >=, <, <=, in, empty.
- **Kiểm tra (AC-03):** cấm eval/PHP/SQL, chặn vòng lặp duyệt, hành động ngoài phạm vi, không quyền.

### MF-04: Duyệt và công bố (Huy)
- **Trang/route:** GET `/publish/{version}` (so sánh); POST `/publish/{version}`.
- **Dữ liệu:** dùng `studio_versions`, `studio_audit_logs`.
- **Xử lý:** dry-run, backfill qua `BackfillJob`, áp dụng trong transaction.
- **Kiểm tra (AC-04):** lỗi giữa chừng vẫn giữ bản cũ, xung đột 409, gửi lặp.

### MF-05: Khôi phục hoặc ngừng cấu hình (Đức, đề xuất)

- Khôi phục v1 tạo ra phiên bản mới (ví dụ v3) có nội dung giống v1; không sửa, không xóa v1 và v2.
- “Ngừng hiển thị” chỉ ẩn trường; giá trị đã lưu được giữ nguyên.
- Trước khi áp dụng: kiểm tra trường/quy tắc còn phụ thuộc và dữ liệu phát sinh sau công bố. Nếu không tương thích thì chặn và yêu cầu kế hoạch chuyển đổi.
- Bắt buộc nhập lý do; ghi nhật ký người làm, thời điểm, trước/sau.

#### Route

| Method | Đường dẫn | Tên route | Việc làm |
|---|---|---|---|
| GET | /modules/studio/versions | modules.studio.versions.index | Xem lịch sử |
| GET | /modules/studio/versions/{version} | modules.studio.versions.show | Xem và so sánh |
| POST | /modules/studio/versions/{version}/rollback | modules.studio.versions.rollback | Khôi phục |
| POST | /modules/studio/versions/{version}/retire | modules.studio.versions.retire | Ngừng dùng |

- **Request:** `reason`, `expected_version`, `idempotency_key`.
- **Lỗi:** 403 không quyền; 404 không tìm thấy hoặc module tắt; 409 phiên bản đã thay đổi hoặc còn phụ thuộc; 422 thiếu/sai dữ liệu.
- **Quyền (đề xuất):** `access Studio` để xem; thêm quyền riêng `studio.rollback` để khôi phục/ngừng. Kiểm tra ở máy chủ, theo phạm vi bản ghi.

#### Dữ liệu và migration (đề xuất)

- `studio_versions`: id, target, number, snapshot (JSON), status, reason, source_version_id, created_by, effective_at. Unique (target, number).
- `studio_audit_logs`: id, actor_id, action, version_id, before, after, created_at.
- Chỉ thêm bảng mới, không sửa bảng lõi. Dùng `string` + PHP Enum, không dùng ENUM. Phạm vi doanh nghiệp/đơn vị **(chờ xác nhận)**.

#### Xử lý và cấu hình

- `RollbackService` chạy trong `DB::transaction()`, có khóa phiên bản và idempotency. Đợt này MF-05 chưa cần queue.
- Không thêm biến env hoặc secret.
- Phụ thuộc: MF-04 (công bố phiên bản), phân quyền lõi.

#### Kiểm tra, triển khai, khôi phục

- STD-AC-05: khôi phục xong, giá trị trường đã lưu vẫn còn.
- Thử thêm: không quyền, hai người khôi phục cùng lúc, gửi lặp, còn phụ thuộc, tắt module. **Kết quả: chưa chạy.**
- Triển khai: sao lưu, migrate, smoke test. Lỗi thì quay lại code trước; không mặc định rollback migration.

### MF-06: AI 1, mô tả tiếng Việt thành schema/DSL (Duẫn)
- **Trang/route:** GET, POST `/ai-schema`; người dùng chấp nhận/từ chối bản nháp.
- **Dữ liệu:** ít nhất 500 cặp tự soạn và review, ít nhất 100 cặp test, chia theo nhóm.
- **Model:** fine-tune/LoRA, chạy nội bộ, chạy nền qua queue; model cụ thể **(chờ chốt)**.
- **Đánh giá:** baseline rule/template và model nền; 2 ablation; parse/type-check ≥98%, F1 ≥0.85, chặn 100% đầu vào nguy hiểm.

### MF-07: AI 2, gợi ý giá trị trường (Khiếu Kiên)
- **Trang/route:** GET, POST `/ai-extract`; chấp nhận/từ chối từng giá trị, kèm trích nguồn và độ chắc chắn.
- **Dữ liệu:** ít nhất 500 record có đánh dấu đoạn nguồn hoặc `absent`, ít nhất 100 đối tượng test.
- **Model:** bộ trích xuất fine-tune riêng, chạy nội bộ; model cụ thể **(chờ chốt)**.
- **Đánh giá:** baseline regex và model nền; 2 ablation; field/span F1 ≥0.85.

## Review

- **Người review / tích hợp:** Phan Văn Huỳnh Đức. **PR:** (điền sau).
