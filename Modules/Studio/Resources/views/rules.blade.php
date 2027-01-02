@if (($asset ?? '') === 'css')
#mf03 {
    --ink: #152e44;
    --quiet: #52697a;
    --edge: #d8e1e7;
    --blue: #1458aa;
    --green: #076657;
    font:
        14px/1.5 system-ui,
        sans-serif;
    color: var(--ink);
    background: #f4f7fa;
    max-width: 1440px;
    margin: auto;
    padding: clamp(12px, 2.6vw, 40px);
    border-radius: 12px;
    overflow-wrap: anywhere;
}
#mf03 * {
    box-sizing: border-box;
}
#mf03 [hidden] {
    display: none !important;
}
#mf03 h1,
#mf03 h2,
#mf03 h3,
#mf03 p {
    margin: 0;
}
#mf03 h1 {
    font-size: clamp(23px, 2.2vw, 32px);
    letter-spacing: -0.7px;
    line-height: 1.25;
}
#mf03 h2 {
    font-size: 19px;
    letter-spacing: -0.35px;
}
#mf03 h3 {
    font-size: 15px;
    display: flex;
    gap: 9px;
    align-items: center;
    margin-bottom: 12px;
}
#mf03 h3 span {
    color: var(--blue);
    background: #eaf2ff;
    border-radius: 6px;
    min-width: 25px;
    text-align: center;
    font-size: 13px;
    line-height: 25px;
}
#mf03 small,
#mf03 .note {
    font-size: 13px;
    color: var(--quiet);
    line-height: 1.55;
}
#mf03 .kicker {
    font-weight: 750;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1.6px;
    color: var(--blue);
    margin-bottom: 6px;
}
#mf03 .top,
#mf03 .row {
    display: flex;
    align-items: center;
    gap: 9px;
    flex-wrap: wrap;
}
#mf03 .top {
    justify-content: space-between;
    margin-bottom: 20px;
}
#mf03 .grid {
    display: grid;
    grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
    gap: 20px;
    align-items: start;
}
#mf03 .card {
    background: white;
    min-width: 0;
    border: 1px solid var(--edge);
    border-radius: 14px;
    box-shadow: 0 3px 9px #21395808;
    padding: clamp(14px, 1.8vw, 26px);
}
#mf03 .block {
    padding: 18px 0;
    border-top: 1px solid #e2e9ef;
    margin-top: 16px;
}
#mf03 .block + .block {
    margin-top: 0;
}
#mf03 .row + .row,
#mf03 .row + .note,
#mf03 .note + .row {
    margin-top: 10px;
}
#mf03 .grow {
    flex: 1 1 130px;
    min-width: 0;
}
#mf03 .line {
    display: flex;
    align-items: end;
    gap: 8px;
    flex-wrap: wrap;
    margin: 10px 0;
    min-width: 0;
}
#mf03 label {
    display: grid;
    gap: 5px;
    color: #334d63;
    font-weight: 600;
    font-size: 13px;
    min-width: 0;
}
#mf03 label.tick {
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: 14px;
    cursor: pointer;
    margin: 12px 0;
}
#mf03 input:not([type='checkbox']),
#mf03 select,
#mf03 button {
    font: inherit;
    font-size: 14px;
    line-height: 1.35;
    min-height: 39px;
    padding: 8px 10px;
    border: 1px solid #c4d1db;
    border-radius: 7px;
    color: var(--ink);
    background: white;
    min-width: 0;
    max-width: 100%;
}
#mf03 input:not([type='checkbox']),
#mf03 select {
    width: 100%;
    font-weight: 400;
}
#mf03 input[type='checkbox'] {
    accent-color: var(--blue);
    width: 16px;
    height: 16px;
    margin: 0;
}
#mf03 button {
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
}
#mf03 :focus-visible {
    outline: 3px solid #83b7fb;
    outline-offset: 2px;
}
#mf03 button:hover {
    background: #f0f5fb;
}
#mf03 button:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}
#mf03 button.primary {
    background: var(--blue);
    border-color: var(--blue);
    color: white;
    padding-inline: 18px;
}
#mf03 button.primary:hover {
    background: #0b458a;
}
#mf03 button.subtle {
    color: var(--blue);
    background: #f6f9ff;
    border-color: #ceddf0;
}
#mf03 button.remove {
    color: #a13130;
    background: #fff;
    border-color: #ebd3d3;
}
#mf03 .group {
    border-left: 3px solid #c8dcf5;
    padding-left: 13px;
    margin: 12px 0;
}
#mf03 .group .group {
    background: #f6f9fd;
    border: 1px solid var(--edge);
    border-radius: 9px;
    padding: 12px;
}
#mf03 .condition {
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr) minmax(0, 1fr) auto;
    gap: 8px;
    align-items: end;
    margin: 12px 0;
}
#mf03 .value {
    display: grid;
    gap: 6px;
    min-width: 0;
}
#mf03 .value .line {
    margin: 0;
    flex-wrap: nowrap;
}
#mf03 .mini {
    font-size: 12px;
    min-height: 32px;
    padding: 6px 9px;
}
#mf03 details {
    border: 1px solid var(--edge);
    border-radius: 8px;
    padding: 10px 12px;
    margin-bottom: 16px;
}
#mf03 summary {
    cursor: pointer;
    font-weight: 600;
    color: var(--quiet);
}
#mf03 pre {
    background: #f4f7f9;
    max-height: 290px;
    overflow: auto;
    padding: 12px;
    white-space: pre-wrap;
    font: 13px/1.55 monospace;
}
#mf03 .notice {
    margin: 12px 0;
    background: #eaf7f3;
    color: var(--green);
    padding: 11px 14px;
    border: 1px solid #b8dfd2;
    border-radius: 8px;
    white-space: pre-line;
}
#mf03 .error {
    background: #fff2f1;
    color: #9b2723;
    border-color: #f5c6c3;
}
#mf03 .sim {
    position: sticky;
    top: 12px;
}
#mf03 .sim h2 {
    margin-bottom: 5px;
}
#mf03 .sim .presets {
    margin: 16px 0;
}
#mf03 .sim label {
    margin-top: 11px;
}
#mf03 #mf-run {
    width: 100%;
    margin-top: 5px;
}
#mf03 .result {
    border-radius: 10px;
    margin-top: 17px;
    padding: 16px;
    background: #f5f8fc;
    border: 1px solid var(--edge);
}
#mf03 .result dl {
    margin: 0;
}
#mf03 dt {
    font-size: 12px;
    font-weight: 650;
    color: var(--quiet);
    margin-top: 13px;
}
#mf03 dd {
    margin: 2px 0 0;
    font-weight: 530;
    white-space: pre-line;
}
#mf03 .result strong {
    font-size: 17px;
}
#mf03 .good {
    color: var(--green);
}
#mf03 .bad {
    color: #b52d28;
}
#mf03 .sim .foot {
    display: block;
    margin-top: 14px;
}
#mf03 .actions {
    justify-content: space-between;
}
#mf03 #mf-priority {
    max-width: 125px;
}
#mf03 #mf-sample {
    max-height: 43vh;
    overflow: auto;
    padding: 3px;
}
@media (max-width: 1040px) {
    #mf03 .grid {
        grid-template-columns: 1fr;
    }
    #mf03 .sim {
        position: static;
    }
}
@media (max-width: 640px) {
    #mf03 .condition {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    }
    #mf03 .group {
        padding-left: 7px;
    }
    #mf03 .row > * {
        max-width: 100%;
    }
    #mf03 .line > label {
        flex: 1 1 130px;
    }
    #mf03 .card {
        padding: 13px;
    }
    #mf03 #mf-priority {
        max-width: 100%;
    }
}
@media (max-width: 500px) {
    #mf03 .condition {
        grid-template-columns: minmax(0, 1fr);
    }
    #mf03 .condition > .remove {
        justify-self: end;
    }
    #mf03 .line > label,
    #mf03 #mf-rules {
        flex-basis: 100%;
    }
    #mf03 #mf-actions .line > label,
    #mf03 #mf-approval .line > label,
    #mf03 .card > .row:first-child label {
        flex-basis: 100%;
    }
    #mf03 #mf-actions .line,
    #mf03 #mf-approval .line {
        justify-content: end;
    }
}
@php return; @endphp
@endif
@if (($asset ?? '') === 'js')
(() => {
    'use strict';
    const root = document.getElementById('mf03');
    if (!root) return;
    const $ = (key) => root.querySelector('#mf-' + key);
    const { fields, roles, rules, entity, base, token } = JSON.parse(root.dataset.screen);
    const roleNames = Object.keys(roles);
    const keys = Object.keys(fields);
    const captions = {
        eq: 'Bằng (=)',
        neq: 'Khác (≠)',
        gt: 'Lớn hơn',
        gte: 'Lớn hơn hoặc bằng',
        lt: 'Nhỏ hơn',
        lte: 'Nhỏ hơn hoặc bằng',
        between: 'Trong khoảng',
        contains: 'Có chứa',
        starts_with: 'Bắt đầu bằng',
        in: 'Thuộc tập',
        not_in: 'Ngoài tập',
        is_empty: 'Đang trống',
        is_not_empty: 'Có giá trị',
    };
    const fieldOptions = keys.map((key) => [key, fields[key].label + ' · ' + key]);
    const has = (obj, key) => Object.prototype.hasOwnProperty.call(obj, key);
    const title = (key) => (has(fields, key) ? fields[key].label + ' (' + key + ')' : key);
    const make = (tag, cls = '', text = '') => {
        const node = document.createElement(tag);
        node.className = cls;
        node.textContent = text;
        return node;
    };
    function label(text, control, cls = 'grow') {
        const el = make('label', cls, text);
        el.append(control);
        return el;
    }
    function button(text, fn, cls = 'subtle mini') {
        const el = make('button', cls, text);
        el.type = 'button';
        el.addEventListener('click', fn);
        return el;
    }
    function select(options, value, change) {
        const el = make('select');
        for (const [key, text] of options) el.add(new Option(text, String(key)));
        if (value != null && !options.some(([key]) => String(key) === String(value))) {
            el.add(new Option('Không còn hợp lệ · ' + value, String(value)));
        }
        el.value = String(value ?? '');
        el.addEventListener('change', () => change(el.value));
        return el;
    }
    const copy = (obj) => JSON.parse(JSON.stringify(obj));
    const sampleReady = has(fields, 'priority') && has(fields, 'delivery_note');
    $('sample-help').hidden = sampleReady;
    $('ok').disabled = $('fail').disabled = !sampleReady;
    const initialKey = has(fields, 'priority') ? 'priority' : keys[0];
    const emptyCondition = () => ({
        field: initialKey,
        operator: fields[initialKey]?.operators.includes('eq') ? 'eq' : 'is_not_empty',
        value: initialKey === 'priority' ? 1 : null,
    });
    const defaultAction = () => ({
        type: 'require_field',
        field: has(fields, 'delivery_note') ? 'delivery_note' : initialKey,
    });
    const firstRole = has(roles, 'manager') ? 'manager' : roleNames[0];
    const approval = () => ({ type: 'require_approval', steps: [{ id: 's1', role: firstRole }], edges: [] });
    let draft,
        busy = false,
        revision = 0;
    let sample = {};
    const opEmpty = (op) => ['is_empty', 'is_not_empty'].includes(op);

    function control(key, value, onChange) {
        const meta = fields[key];
        if (meta?.type === 'boolean' || meta?.type === 'select') {
            const items = meta.type === 'boolean' ? [true, false] : meta.options;
            const index = items.indexOf(value);
            const choices = items.map((v, i) => [
                String(i),
                typeof v === 'boolean' ? (v ? 'Đúng' : 'Sai') : String(v),
            ]);
            return select([['', 'Chưa nhập'], ...choices], index < 0 ? '' : String(index), (v) =>
                onChange(v === '' ? null : items[Number(v)])
            );
        }
        const input = make('input');
        const numeric = ['integer', 'decimal'].includes(meta?.type);
        input.type = numeric ? 'number' : meta?.type === 'date' ? 'date' : 'text';
        if (numeric) input.step = meta.type === 'integer' ? '1' : 'any';
        if (meta?.type === 'datetime') input.placeholder = '2027-01-01T10:00';
        input.value = value ?? '';
        input.addEventListener('input', () => {
            const v = input.value;
            const rounded = meta?.type === 'integer' && v !== '' && !Number.isSafeInteger(Number(v));
            input.setCustomValidity(
                rounded ? 'Hãy nhập một số nguyên nằm trong giới hạn chính xác của trình duyệt.' : ''
            );
            onChange(numeric ? (v === '' ? null : Number(v)) : v);
        });
        return input;
    }

    function message(text = '', error = false) {
        $('notice').hidden = !text;
        $('notice').classList.toggle('error', error);
        $('notice').textContent = text;
    }
    function cleanDsl() {
        const dsl = copy(draft.dsl);
        const clean = (group) =>
            group.conditions.forEach((node) => {
                if (node.logic) clean(node);
                else if (opEmpty(node.operator)) delete node.value;
            });
        clean(dsl.when);
        return dsl;
    }
    function invalidate() {
        revision++;
        $('result').hidden = true;
        $('sim-error').hidden = true;
        $('pending').hidden = false;
    }
    function changed() {
        invalidate();
        message();
        $('cycle').hidden = true;
        $('json').textContent = JSON.stringify(cleanDsl(), null, 2);
    }
    function redraw() {
        $('conditions').replaceChildren(groupUI(draft.dsl.when, 1));
        $('actions').replaceChildren();
        $('approval').replaceChildren();
        draft.dsl.actions.forEach((action, index) => {
            if (action.type === 'require_approval') return;
            const line = make('div', 'line');
            line.append(
                label(
                    'Hành động',
                    select(
                        [
                            ['require_field', 'Bắt buộc nhập'],
                            ['set_readonly', 'Khóa chỉ đọc'],
                        ],
                        action.type,
                        (v) => {
                            action.type = v;
                            changed();
                        }
                    )
                ),
                label(
                    'Trường',
                    select(fieldOptions, action.field, (v) => {
                        action.field = v;
                        changed();
                    })
                ),
                button(
                    'Xóa',
                    () => {
                        draft.dsl.actions.splice(index, 1);
                        redraw();
                    },
                    'remove mini'
                )
            );
            $('actions').append(line);
        });
        const route = draft.dsl.actions.find((a) => a.type === 'require_approval');
        $('require').checked = !!route;
        $('require').disabled = !route && (!roleNames.length || draft.dsl.actions.length >= 20);
        $('no-roles').hidden = !!roleNames.length;
        if (route) approvalUI(route);
        $('add-action').disabled = draft.dsl.actions.length >= 20;
        changed();
    }
    function countLeaves(group) {
        return group.conditions.reduce((n, c) => n + (c.logic ? countLeaves(c) : 1), 0);
    }
    function groupUI(group, depth, remove) {
        const box = make('div', 'group');
        const header = make('div', 'row');
        header.append(
            label(
                depth === 1 ? 'Điều kiện khớp khi' : 'Nhóm con',
                select(
                    [
                        ['AND', 'Tất cả đều đúng (AND)'],
                        ['OR', 'Ít nhất một đúng (OR)'],
                    ],
                    group.logic,
                    (v) => {
                        group.logic = v;
                        changed();
                    }
                )
            )
        );
        if (remove) header.append(button('Xóa nhóm', remove, 'remove mini'));
        box.append(header);
        group.conditions.forEach((node, index) => {
            const del = () => {
                group.conditions.splice(index, 1);
                redraw();
            };
            if (node.logic) {
                box.append(groupUI(node, depth + 1, del));
                return;
            }
            const line = make('div', 'condition');
            const reset = (op) => {
                node.operator = op;
                node.value = op === 'between' ? [null, null] : ['in', 'not_in'].includes(op) ? [null] : null;
                redraw();
            };
            const supported = fields[node.field]?.operators ?? [];
            line.append(
                label(
                    'Trường',
                    select(fieldOptions, node.field, (key) => {
                        node.field = key;
                        reset(fields[key].operators.includes('eq') ? 'eq' : fields[key].operators[0]);
                    })
                )
            );
            line.append(
                label(
                    'Toán tử',
                    select(
                        supported.map((op) => [op, captions[op]]),
                        node.operator,
                        reset
                    )
                )
            );
            const values = make('div', 'value');
            if (Array.isArray(node.value)) {
                const range = node.operator === 'between';
                node.value.forEach((v, i) => {
                    const row = make('div', 'line');
                    row.append(
                        label(
                            range ? (i ? 'Đến' : 'Từ') : 'Giá trị ' + (i + 1),
                            control(node.field, v, (val) => {
                                node.value[i] = val;
                                changed();
                            })
                        )
                    );
                    if (!range && node.value.length > 1)
                        row.append(
                            button(
                                '−',
                                () => {
                                    node.value.splice(i, 1);
                                    redraw();
                                },
                                'remove mini'
                            )
                        );
                    values.append(row);
                });
                if (!range && node.value.length < 100)
                    values.append(
                        button('+ Giá trị', () => {
                            node.value.push(null);
                            redraw();
                        })
                    );
            } else if (!opEmpty(node.operator)) {
                values.append(
                    label(
                        'Giá trị',
                        control(node.field, node.value, (v) => {
                            node.value = v;
                            changed();
                        })
                    )
                );
            }
            line.append(values, button('Xóa', del, 'remove mini'));
            box.append(line);
        });
        if (countLeaves(draft.dsl.when) < 20 && group.conditions.length < 20) {
            const tools = make('div', 'row');
            tools.append(
                button('+ Điều kiện', () => {
                    group.conditions.push(emptyCondition());
                    redraw();
                })
            );
            if (depth === 1)
                tools.append(
                    button('+ Nhóm con', () => {
                        group.conditions.push({ logic: 'OR', conditions: [emptyCondition()] });
                        redraw();
                    })
                );
            box.append(tools);
        }
        return box;
    }
    function approvalUI(route) {
        const box = $('approval');
        const steps = route.steps.map((s) => [s.id, s.id + ' · ' + (roles[s.role] ?? s.role)]);
        route.steps.forEach((step, i) => {
            const line = make('div', 'line');
            line.append(
                label(
                    'Bước ' + step.id,
                    select(
                        roleNames.map((k) => [k, roles[k]]),
                        step.role,
                        (v) => {
                            step.role = v;
                            redraw();
                        }
                    )
                ),
                button(
                    'Xóa bước',
                    () => {
                        route.steps.splice(i, 1);
                        route.edges = route.edges.filter((e) => e.from !== step.id && e.to !== step.id);
                        redraw();
                    },
                    'remove mini'
                )
            );
            box.append(line);
        });
        if (route.steps.length < 20 && roleNames.length) {
            box.append(
                button('+ Bước duyệt', () => {
                    let i = 1;
                    while (route.steps.some((s) => s.id === 's' + i)) i++;
                    route.steps.push({ id: 's' + i, role: firstRole });
                    redraw();
                })
            );
        }
        route.edges.forEach((edge, i) => {
            const line = make('div', 'line');
            line.append(
                label(
                    'Từ bước',
                    select(steps, edge.from, (v) => {
                        edge.from = v;
                        changed();
                    })
                ),
                label(
                    'Đến bước',
                    select(steps, edge.to, (v) => {
                        edge.to = v;
                        changed();
                    })
                ),
                button(
                    'Xóa cạnh',
                    () => {
                        route.edges.splice(i, 1);
                        redraw();
                    },
                    'remove mini'
                )
            );
            box.append(line);
        });
        if (steps.length && route.edges.length < 400) {
            box.append(
                button('+ Thứ tự chuyển', () => {
                    const i = Math.min(route.edges.length, steps.length - 1);
                    route.edges.push({ from: steps[i][0], to: steps[(i + 1) % steps.length][0] });
                    redraw();
                })
            );
        }
    }

    function load(rule) {
        draft = rule
            ? copy(rule)
            : {
                  id: null,
                  name: 'Đơn hàng ưu tiên',
                  priority_order: 100,
                  dsl: {
                      version: 1,
                      entity,
                      when: { logic: 'AND', conditions: [emptyCondition()] },
                      actions: [defaultAction(), ...(has(roles, 'manager') ? [approval()] : [])],
                  },
              };
        $('name').value = draft.name;
        $('priority').value = draft.priority_order;
        $('delete').disabled = !draft.id;
        $('rules').replaceChildren(new Option('Bản nháp mới', ''));
        rules.sort((a, b) => a.priority_order - b.priority_order || a.id - b.id);
        rules.forEach((r) =>
            $('rules').add(new Option(r.priority_order + ' · ' + r.name + ' (#' + r.id + ')', String(r.id)))
        );
        $('rules').value = draft.id ?? '';
        redraw();
    }
    function preset(ok) {
        sample = {};
        if (has(fields, 'priority')) sample.priority = 1;
        if (has(fields, 'delivery_note')) sample.delivery_note = ok ? 'Giao trước 10 giờ' : '';
        $('sample').replaceChildren();
        keys.forEach((key) =>
            $('sample').append(
                label(
                    title(key),
                    control(key, sample[key], (value) => {
                        sample[key] = value;
                        invalidate();
                    })
                )
            )
        );
        invalidate();
    }
    function showResult(result) {
        $('pending').hidden = true;
        $('result').hidden = false;
        $('passed').textContent = result.passed ? 'ĐẠT' : 'KHÔNG ĐẠT';
        $('passed').className = result.passed ? 'good' : 'bad';
        $('matched').textContent =
            result.matched_rules.map((r) => r.name + ' (' + r.priority_order + ')').join('\n') || 'Không có';
        $('missing').textContent = result.missing_required_fields.map(title).join(', ') || 'Không có';
        $('readonly').textContent = result.readonly_fields.map(title).join(', ') || 'Không có';
        $('steps').textContent =
            result.approval_steps
                .map((s, i) => i + 1 + '. ' + (roles[s.role] ?? s.role) + ' · ' + s.id)
                .join('\n') || 'Không yêu cầu duyệt';
    }
    async function send(kind) {
        if (busy) return;
        if (kind === 'delete' && (!draft.id || !confirm('Xóa bản nháp “' + draft.name + '”?'))) return;
        const sim = kind === 'simulate';
        if (kind !== 'delete') {
            const scope = sim ? root : root.querySelector('.card');
            const invalid = scope.querySelector('input:invalid');
            if (invalid) {
                invalid.reportValidity();
                return;
            }
        }
        const id = draft.id;
        const payload = { name: draft.name, priority_order: draft.priority_order, dsl: cleanDsl() };
        if (sim) Object.assign(payload, { sample, include_drafts: $('all').checked, editing_id: id });
        const endpoint = base + (sim ? '/simulate' : id ? '/' + id : '');
        const method = sim ? 'POST' : kind === 'delete' ? 'DELETE' : id ? 'PUT' : 'POST';
        busy = true;
        invalidate();
        const submitted = revision;
        message();
        $('cycle').hidden = true;
        const locked = [...root.querySelectorAll('input,select,button')].filter((el) => !el.disabled);
        locked.forEach((el) => (el.disabled = true));
        root.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(endpoint, {
                method,
                credentials: 'same-origin',
                redirect: 'error',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
                body: kind === 'delete' ? undefined : JSON.stringify(payload),
            });
            const result = response.status === 204 ? {} : await response.json().catch(() => null);
            if (revision !== submitted) return;
            if (!response.ok) {
                const errors = result?.errors ?? {};
                const cycle = errors.approval_route?.[0];
                if (cycle) {
                    $('cycle').hidden = false;
                    $('cycle').textContent = 'Tuyến duyệt bị vòng lặp: ' + cycle;
                }
                const hints = {
                    403: 'Bạn không có quyền thao tác Studio.',
                    404: 'Không tìm thấy bản nháp hoặc đường dẫn.',
                    419: 'Phiên làm việc đã hết hạn. Hãy tải lại trang.',
                };
                const msg =
                    hints[response.status] ??
                    (Object.entries(errors)
                        .map(([key, items]) => key + ' · ' + items.join(' '))
                        .join('\n') ||
                        result?.message ||
                        'Yêu cầu thất bại.');
                if (sim) {
                    $('sim-error').hidden = false;
                    $('sim-error').textContent = msg;
                    $('pending').hidden = true;
                }
                message(msg, true);
                return;
            }
            if (sim) {
                showResult(result);
                return;
            }
            const index = rules.findIndex((r) => r.id === id);
            if (kind === 'delete') {
                if (index >= 0) rules.splice(index, 1);
                load(null);
                message('Đã xóa bản nháp.');
            } else {
                if (!result?.rule) throw new Error('response');
                if (index >= 0) rules[index] = result.rule;
                else rules.push(result.rule);
                load(result.rule);
                message('Đã lưu bản nháp #' + draft.id + '.');
            }
        } catch {
            message('Không nhận được phản hồi hợp lệ. Kiểm tra kết nối, phiên đăng nhập và route MF-03.', true);
        } finally {
            locked.forEach((el) => (el.disabled = false));
            $('delete').disabled = !draft.id;
            $('require').disabled = !$('require').checked && (!roleNames.length || draft.dsl.actions.length >= 20);
            $('add-action').disabled = draft.dsl.actions.length >= 20;
            root.removeAttribute('aria-busy');
            busy = false;
        }
    }

    if (!keys.length) {
        message('Chưa có trường hợp lệ. Hãy kiểm tra cấu hình trường ở Tab 1.', true);
        root.querySelectorAll('button,input,select').forEach((el) => (el.disabled = true));
        return;
    }
    $('name').oninput = (e) => {
        draft.name = e.target.value;
        changed();
    };
    $('priority').oninput = (e) => {
        draft.priority_order = e.target.value === '' ? null : Number(e.target.value);
        changed();
    };
    $('rules').onchange = (e) => load(rules.find((r) => r.id === Number(e.target.value)));
    $('new').onclick = () => load(null);
    $('delete').onclick = () => send('delete');
    $('add-action').onclick = () => {
        draft.dsl.actions.push(defaultAction());
        redraw();
    };
    $('require').onchange = (e) => {
        draft.dsl.actions = draft.dsl.actions.filter((a) => a.type !== 'require_approval');
        if (e.target.checked) draft.dsl.actions.push(approval());
        redraw();
    };
    $('save').onclick = () => send('save');
    $('ok').onclick = () => preset(true);
    $('fail').onclick = () => preset(false);
    $('all').onchange = invalidate;
    $('run').onclick = () => send('simulate');
    load(rules[0]);
    preset(true);
})();
@php return; @endphp
@endif
@if (!isset($screen))
    <p>MF-03 cần trỏ GET /modules/studio/rules đến RuleController@index để nạp dữ liệu.</p>
    @php return; @endphp
@endif
@extends('studio::app')
@section('content')
<link rel="stylesheet" href="{{ $screen['base'] }}?asset=css">
<main id="mf03" data-screen="{{ json_encode($screen, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) }}">
    <header class="top">
        <div>
            <p class="kicker">Studio &nbsp; / &nbsp; Tab 03</p>
            <h1>Quy tắc &amp; tuyến duyệt</h1>
        </div>
        <label>Đối tượng
            <select id="mf-entity"><option>{{ $screen['entity'] }}</option></select>
        </label>
    </header>
    <div class="grid">
        <section class="card" aria-label="Dựng quy tắc">
            <div class="row">
                <label class="grow">Quy tắc đã lưu<select id="mf-rules"></select></label>
                <button id="mf-new" class="subtle" type="button">+ Tạo mới</button>
                <button id="mf-delete" class="remove" type="button" disabled>Xóa</button>
            </div>
            <div class="line">
                <label class="grow">Tên quy tắc<input id="mf-name" maxlength="255" required></label>
                <label>Thứ tự ưu tiên<input id="mf-priority" type="number" min="0" max="1000000" step="1" required></label>
            </div>
            <p class="note">Số nhỏ được xét trước. Nếu bằng nhau, xét theo mã bản nháp tăng dần.</p>
            <div class="block">
                <h3><span>1</span> Nếu đơn hàng thỏa điều kiện</h3>
                <div id="mf-conditions"></div>
                <p class="note">Tối đa 20 điều kiện trong hai tầng nhóm.</p>
            </div>
            <div class="block">
                <h3><span>2</span> Thì áp dụng hành động</h3>
                <div id="mf-actions"></div>
                <button id="mf-add-action" class="subtle mini" type="button">+ Hành động</button>
            </div>
            <div class="block">
                <h3><span>3</span> Tuyến duyệt</h3>
                <label class="tick"><input id="mf-require" type="checkbox"> Yêu cầu phê duyệt</label>
                <p id="mf-no-roles" class="note" hidden>Chưa có vai trò web. Cần tạo vai trò trước khi cấu hình tuyến duyệt.</p>
                <div id="mf-approval"></div>
                <div role="alert" id="mf-cycle" class="notice error" hidden></div>
            </div>
            <details><summary>Xem JSON DSL (chỉ đọc)</summary><pre id="mf-json"></pre></details>
            <div class="row actions">
                <small>Chỉ lưu vào bản nháp</small>
                <button id="mf-save" type="button" class="primary">Lưu nháp</button>
            </div>
            <div role="status" aria-live="polite" class="notice" id="mf-notice" hidden></div>
        </section>
        <aside class="card sim" aria-label="Mô phỏng">
            <h2>Mô phỏng</h2>
            <p class="note">Thử quy tắc đang chỉnh sửa trước khi lưu.</p>
            <div class="row presets">
                <button type="button" class="subtle grow" id="mf-ok">Ca hợp lệ</button>
                <button type="button" class="subtle grow" id="mf-fail">Ca lỗi</button>
            </div>
            <p id="mf-sample-help" class="note" hidden>Hai ca mẫu cần cả priority và delivery_note. Bạn vẫn có thể nhập dữ liệu thử cho các trường hiện có.</p>
            <div id="mf-sample"></div>
            <label class="tick"><input type="checkbox" id="mf-all"> Xét cả các bản nháp khác</label>
            <button class="primary" id="mf-run" type="button">Chạy mô phỏng</button>
            <div id="mf-pending" class="result note">Kết quả sẽ xuất hiện sau khi chạy mô phỏng.</div>
            <div id="mf-sim-error" role="alert" class="notice error" hidden></div>
            <div id="mf-result" class="result" aria-live="polite" hidden>
                <strong id="mf-passed"></strong>
                <dl>
                    <dt>Quy tắc khớp (thứ tự ưu tiên)</dt><dd id="mf-matched"></dd>
                    <dt>Ô bắt buộc còn thiếu</dt><dd id="mf-missing"></dd>
                    <dt>Ô chỉ đọc</dt><dd id="mf-readonly"></dd>
                    <dt>Bước duyệt dự kiến</dt><dd id="mf-steps"></dd>
                </dl>
            </div>
            <small class="foot">Dữ liệu thử chạy in-memory, không ghi CSDL thật.</small>
        </aside>
    </div>
</main>
<script src="{{ $screen['base'] }}?asset=js" defer></script>
@endsection
@if ($standalone)
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quy tắc &amp; tuyến duyệt · Studio</title>
</head>
<body>
    @yield('content')
</body>
</html>
@php return; @endphp
@endif
