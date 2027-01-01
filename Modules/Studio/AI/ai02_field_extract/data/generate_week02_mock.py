import json
from hashlib import sha256
from pathlib import Path


DATA_DIR = Path(__file__).resolve().parent
OUTPUT_JSON = DATA_DIR / "week02_mock_250.json"
OUTPUT_MANIFEST = DATA_DIR / "week02_mock_manifest.json"
OUTPUT_WIREFRAME = (
    DATA_DIR.parent.parent.parent
    / "Resources"
    / "views"
    / "ai_extract"
    / "week02_wireframe.html"
)

FIELDS = [
    ("start_date", "date", "2027-01-20"),
    ("budget", "currency", {"amount": 1250, "currency": "VND"}),
    ("customer_ref", "relation", "c-100"),
    ("approved", "boolean", True),
    ("project_name", "text", "Triển khai ERP"),
]


def make_context(index, field_name, value):
    base = f"Hồ sơ giả #{index:03d}"
    if field_name == "start_date":
        return f"{base}: Hợp đồng hiệu lực từ 20/01/2027."
    if field_name == "budget":
        return f"{base}: Ngân sách đề xuất 1250 VND."
    if field_name == "customer_ref":
        return f"{base}: Khách hàng liên quan là C-100."
    if field_name == "approved":
        return f"{base}: Hội đồng đã duyệt bản cuối."
    return f"{base}: Tên dự án là Triển khai ERP."


def span_for(context, evidence):
    start = context.index(evidence)
    return start, start + len(evidence)


def make_record(index):
    field_name, field_type, value = FIELDS[(index - 1) % len(FIELDS)]
    context = make_context(index, field_name, value)
    evidence = {
        "start_date": "20/01/2027",
        "budget": "1250 VND",
        "customer_ref": "C-100",
        "approved": "đã duyệt",
        "project_name": "Triển khai ERP",
    }[field_name]
    start, end = span_for(context, evidence)
    source_id = f"mock-source-{index:03d}"

    record = {
        "id": f"week02-mock-{index:03d}",
        "record_snapshot": {
            "customer": f"Khách hàng giả {index:03d}",
            "status": "draft",
        },
        "field_schema": {
            "name": field_name,
            "type": field_type,
            "required": index % 3 != 0,
            "readonly": False,
            "candidates": ["c-100", "c-200"] if field_type == "relation" else [],
            "currency": "VND" if field_type == "currency" else None,
        },
        "authorized_context": context,
        "source_refs": [
            {
                "source_id": source_id,
                "text": evidence,
                "start": start,
                "end": end,
            }
        ],
        "cutoff": "2026-12-25T12:00:00+07:00",
        "variant": f"mock-{field_type}",
        "annotation_status": "unlabeled",
        "labels": [],
        "mock_proposal": {
            "field_name": field_name,
            "typed_value": value,
            "span_refs": [
                {
                    "source_id": source_id,
                    "start": start,
                    "end": end,
                    "text": evidence,
                }
            ],
            "confidence": round(0.72 + (index % 25) * 0.01, 2),
            "status": "proposed",
        },
    }

    if index <= 125:
        bucket = (index - 1) % 3
        record["annotation_status"] = "labeled"
        if bucket == 0:
            record["labels"] = [
                {
                    "field": field_name,
                    "value": value,
                    "span": {
                        "source_id": source_id,
                        "start": start,
                        "end": end,
                    },
                    "status": "present",
                }
            ]
        elif bucket == 1:
            record["labels"] = [
                {
                    "field": field_name,
                    "value": None,
                    "span": None,
                    "status": "absent",
                }
            ]
            record["mock_proposal"]["status"] = "abstained"
            record["mock_proposal"]["typed_value"] = None
            record["mock_proposal"]["confidence"] = 0.35
        else:
            record["labels"] = [
                {
                    "field": field_name,
                    "value": None,
                    "span": None,
                    "status": "abstain",
                    "reason": "mock_ambiguous",
                }
            ]
            record["mock_proposal"]["status"] = "abstained"
            record["mock_proposal"]["typed_value"] = None
            record["mock_proposal"]["confidence"] = 0.41

    return record


def write_wireframe(records):
    output = """<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AI2 - Wireframe tuần 2</title>
  <style>
    :root { font-family: Arial, sans-serif; color: #172033; background: #f4f7fb; }
    body { margin: 0; padding: 24px; }
    main { max-width: 1180px; margin: auto; }
    .notice { padding: 12px; background: #fff4ce; border: 1px solid #f0c36a; border-radius: 8px; }
    .toolbar { display: flex; gap: 12px; margin: 16px 0; }
    select, button { padding: 8px 10px; border: 1px solid #bdc7d8; border-radius: 6px; }
    .card { background: white; border: 1px solid #d9e1ed; border-radius: 10px; padding: 16px; margin-bottom: 12px; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .source { background: #f7f9fc; padding: 10px; border-left: 3px solid #5b79ba; white-space: pre-wrap; }
    .confidence { font-weight: bold; }
    .actions { display: flex; gap: 8px; margin-top: 12px; }
    .accept { background: #dff5e5; border-color: #59a86d; }
    .reject { background: #fde5e5; border-color: #d16b6b; }
    .muted { color: #657187; }
  </style>
</head>
<body>
<main>
  <h1>AI2 - Gợi ý giá trị trường</h1>
  <div class="notice">Wireframe mock tuần 2. Dữ liệu synthetic; không dùng train/eval hoặc ghi dữ liệu thật.</div>
  <div class="toolbar">
    <select id="filter">
      <option value="all">Tất cả 250 record</option>
      <option value="labeled">Đã gán nhãn (125)</option>
      <option value="unlabeled">Chưa gán nhãn (125)</option>
    </select>
  </div>
  <div id="cards"></div>
</main>
<script>
const records = __MOCK_DATA__;
const cards = document.getElementById("cards");
const filter = document.getElementById("filter");

function render() {
  const selected = records.filter(r => filter.value === "all" || r.annotation_status === filter.value);
  cards.innerHTML = selected.map(r => {
    const p = r.mock_proposal;
    const source = r.source_refs.map(s => s.text).join(" | ");
    const value = p.typed_value === null ? "Không đề xuất" : JSON.stringify(p.typed_value);
    return `<section class="card">
      <div class="grid">
        <div>
          <h2>${r.id}</h2>
          <div class="muted">${r.field_schema.name} (${r.field_schema.type}) · ${r.annotation_status}</div>
          <p><strong>Gợi ý:</strong> ${value}</p>
          <p><strong>Trạng thái:</strong> ${p.status}</p>
          <p class="confidence">Độ chắc chắn: ${(p.confidence * 100).toFixed(0)}%</p>
        </div>
        <div>
          <h3>Ngữ cảnh/nguồn</h3>
          <div class="source">${r.authorized_context}</div>
          <p class="muted">Span: ${source}</p>
        </div>
      </div>
      <div class="actions">
        <button class="accept" onclick="this.textContent='Đã chấp nhận'">Chấp nhận</button>
        <button class="reject" onclick="this.textContent='Đã từ chối'">Từ chối</button>
      </div>
    </section>`;
  }).join("");
}
filter.addEventListener("change", render);
render();
</script>
</body>
</html>
"""
    OUTPUT_WIREFRAME.parent.mkdir(parents=True, exist_ok=True)
    OUTPUT_WIREFRAME.write_text(
        output.replace("__MOCK_DATA__", json.dumps(records, ensure_ascii=False)),
        encoding="utf-8",
        newline="\n",
    )


def main():
    records = [make_record(index) for index in range(1, 251)]
    OUTPUT_JSON.write_text(
        json.dumps(records, ensure_ascii=False, indent=2),
        encoding="utf-8",
        newline="\n",
    )
    write_wireframe(records)

    payload = OUTPUT_JSON.read_bytes()
    manifest = {
        "artifact": "STD-AI-02 Week 2 synthetic mock",
        "purpose": "UI wireframe and mock labeling workflow",
        "training_status": "not_for_training",
        "record_count": len(records),
        "labeled_count": sum(r["annotation_status"] == "labeled" for r in records),
        "unlabeled_count": sum(r["annotation_status"] == "unlabeled" for r in records),
        "source": "Deterministic synthetic generation",
        "license_or_consent": "No real or production data",
        "sha256": sha256(payload).hexdigest(),
        "wireframe": str(OUTPUT_WIREFRAME.relative_to(DATA_DIR.parent.parent.parent)),
    }
    OUTPUT_MANIFEST.write_text(
        json.dumps(manifest, ensure_ascii=False, indent=2),
        encoding="utf-8",
        newline="\n",
    )
    print(
        f"PASS: {len(records)} records, "
        f"{manifest['labeled_count']} labeled, "
        f"{manifest['unlabeled_count']} unlabeled"
    )


if __name__ == "__main__":
    main()
