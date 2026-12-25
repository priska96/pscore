jQuery(function ($) {
    const config = window.pscoreMatchFields;
    const field = name => document.querySelector('.acf-field[data-name="' + name + '"] select');
    const student = field('student_login'), teacher = field('teacher_login'), subject = field('subject');
    if (!student || !teacher || !subject) return;
    const selected = () => Array.from(subject.selectedOptions, opt => opt.value).filter(Boolean);
    const saved = {student: student.value, teacher: teacher.value, subjects: selected()};
    const note = document.createElement('p');
    note.className = 'description';
    note.setAttribute('role', 'status');
    subject.parentNode.append(note);

    function refresh() {
        const s = config.subjects.student?.[student.value] || [];
        const t = config.subjects.teacher?.[teacher.value] || [];
        const current = selected();
        const same = student.value === saved.student && teacher.value === saved.teacher;
        const a = config.reserved[student.value.toLowerCase()];
        const b = config.reserved[teacher.value.toLowerCase()];
        const duplicate = a?.partners?.[teacher.value.toLowerCase()];
        const options = duplicate ? [] : Object.keys(config.labels).filter(key => {
            if (a?.taken?.[key] || b?.taken?.[key]) return false;
            if (!s.length || !t.length) return (!s.length && !t.length) || s.includes(key) || t.includes(key);
            return t.includes(key) && (s.includes(key) || (s.includes('영어') && config.specialties.includes(key)));
        });
        const conflict = !options.length;
        if (same) for (const key of saved.subjects) if (!options.includes(key)) options.push(key);
        subject.replaceChildren();
        for (const key of options) {
            subject.add(new Option(config.labels[key] || key, key, false, current.includes(key)));
        }
        $(subject).trigger('change.select2');
        note.textContent = duplicate ? config.duplicate : conflict ? config.empty :
            (student.value && teacher.value && (!s.length || !t.length) ? config.verify : '');
    }
    $(student).add(teacher).on('change', refresh);
    refresh();
});

jQuery(function ($) {
    const hours = document.getElementById('pscore-slots');
    if (!hours) return;
    const student = $('.acf-field[data-name="student_login"] select');
    const teacher = $('.acf-field[data-name="teacher_login"] select');
    const note = $('#pscore-time-note');
    const ko = document.documentElement.lang.startsWith('ko');
    const options = Array.from(hours.options);
    let version = 0;
    function refreshTimes() {
        const request = ++version;
        const selected = new Set(Array.from(hours.selectedOptions, o => o.value));
        hours.disabled = true; hours.style.display = "none";
        note.text(ko ? '학생과 선생님을 선택하세요.' : 'Select both usernames.');
        if (!student.val() || !teacher.val()) return;
        note.text('…');
        $.post(ajaxurl, {action:'pscore_week', id:$('#post_ID').val(), pscore_week:$('#pscore_week').val(),
            student:student.val(), teacher:teacher.val()}).done(result => {
            if (version !== request) return;
            const [open, confirm] = result.data;
            const choices = options.filter(o => open.includes(Number(o.value)));
            hours.replaceChildren(...choices);
            for (const option of choices) option.selected = selected.has(option.value);
            hours.disabled = !open.length; hours.style.display = open.length ? "" : "none";
            note.text(!open.length ? (ko ? '공통 시간이 없습니다.' : 'No shared time available.') :
                confirm ? (ko ? '가능 시간을 양쪽에 확인하세요.' : 'Flexible or missing hours. Confirm times with both people.') : '');
        }).fail(() => {
            if (version === request) note.text(ko ? '새로고침하세요.' : 'Reload to check availability.');
        });
    }
    student.add(teacher).on('change', refreshTimes);
    refreshTimes();
});
