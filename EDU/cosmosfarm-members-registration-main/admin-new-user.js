(() => {
    const form = document.getElementById('createuser');
    const role = form?.querySelector('#role');
    if (!role) return;
    const { fields, levels, managed, rules, required, area } = pscoreNewUser;
    const passwordLabel = form.querySelector('.user-pass1-wrap th, label[for="pass1"]') || form.querySelector('#pass1')?.closest('tr')?.querySelector('th');
    if (passwordLabel && !passwordLabel.innerText.includes(required)) {
        const marker = document.createElement('strong');
        marker.textContent = required;
        passwordLabel.append(' ', marker);
    }
    const rows = new Map();
    for (const key of [...managed, 'first_name', 'last_name', 'url']) {
        const inputs = [...form.querySelectorAll('[name="' + key + '"], [name="' + key + '[]"]')];
        const row = inputs[0]?.closest('tr');
        if (!row) continue;
        const hint = document.createElement('strong');
        (row.querySelector('th label') || row.querySelector('th'))?.append(' ', hint);
        rows.set(key, { row, inputs, hint });
    }

    function refresh() {
        const groups = rules[role.value] || [];
        const visible = new Set(fields[role.value] || ['first_name', 'last_name', 'url']);
        if (role.value === 'student') {
            for (const input of rows.get('member_student_level_chk')?.inputs || []) {
                if (input.checked && levels[input.value]) visible.add('member_student_level_' + levels[input.value]);
            }
        }
        for (const [key, { row, inputs, hint }] of rows) {
            const show = visible.has(key);
            row.hidden = !show;
            const group = groups.find(items => items.includes(key));
            // Mark one group requirement, not four separately required addresses.
            hint.textContent = group?.[0] === key ? required + (group.length > 1 ? ' ' + area : '') : '';
            for (const input of inputs) {
                input.disabled = !show;
                input.required = show && group?.length === 1 && inputs.length === 1;
            }
        }
    }
    role.addEventListener('change', refresh);
    for (const input of rows.get('member_student_level_chk')?.inputs || []) {
        input.addEventListener('change', refresh);
    }
    window.addEventListener('pageshow', refresh);
    refresh();
})();
