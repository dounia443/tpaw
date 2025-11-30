// assets/js/app.js
document.addEventListener('DOMContentLoaded', () => {
  const tbody = document.getElementById('studentsTbody');
  const search = document.getElementById('search');
  const refreshBtn = document.getElementById('refreshBtn');
  const sortField = document.getElementById('sortField');
  const sortDirBtn = document.getElementById('sortDirBtn');

  let studentsCache = [];

  async function loadStudents() {
    const res = await apiGet('api/get_students.php');
    if (!res.success) {
      tbody.innerHTML = `<tr><td colspan="20" class="p-4 text-red-600">Error: ${res.error || 'Unknown'}</td></tr>`;
      return;
    }
    studentsCache = res.students || [];
    renderTable();
  }

  function compare(a,b,f,dir) {
    const va = (a[f] !== undefined) ? a[f] : '';
    const vb = (b[f] !== undefined) ? b[f] : '';
    if (typeof va === 'number' && typeof vb === 'number') return dir * (va - vb);
    return dir * String(va).localeCompare(String(vb), undefined, {numeric: true});
  }

  function renderTable() {
    const q = (search.value || '').toLowerCase().trim();
    const field = sortField.value;
    const dir = sortDirBtn.dataset.dir === 'asc' ? 1 : -1;

    let list = studentsCache.slice();

    // filter
    if (q) {
      list = list.filter(s => {
        return String(s.id).includes(q) ||
          (s.first_name + ' ' + s.last_name).toLowerCase().includes(q) ||
          (s.last_name + ' ' + s.first_name).toLowerCase().includes(q);
      });
    }

    // sort
    list.sort((a,b) => compare(a,b,field,dir));

    if (list.length === 0) {
      tbody.innerHTML = `<tr><td colspan="20" class="p-4 text-slate-600">No students</td></tr>`;
      return;
    }

    tbody.innerHTML = list.map(s => {
      // determine row color: AP_total vs absent
      const ap = parseInt(s.AP_total) || 0;
      const absent = parseInt(s.Absent_total) || (6 - ap);
      let rowClass = 'bg-white';
      if (ap > absent) rowClass = 'bg-green-50';
      else if (ap < absent) rowClass = 'bg-red-50';
      else rowClass = 'bg-yellow-50'; // orange/amber for equal

      // per-session cells: AP and PA checkboxes + small status text
      const sessionsHtml = [1,2,3,4,5,6].map(i => {
        const si = 'S' + i;
        const pi = 'P' + i;
        const sChecked = s[si] == 1 ? 'checked' : '';
        const pChecked = s[pi] == 1 ? 'checked' : '';
        const presentText = s[si] == 1 ? 'Present' : 'Absent';
        const partText = s[pi] == 1 ? 'Participated' : 'Not Participated';
        return `
          <td class="border p-2 text-center">
            <div class="flex items-center justify-center gap-2">
              <label title="Present (AP)">
                <input data-id="${s.id}" data-field="${si}" class="apToggle" type="checkbox" ${sChecked} />
              </label>
              <label title="Participated (PA)">
                <input data-id="${s.id}" data-field="${pi}" class="paToggle" type="checkbox" ${pChecked} />
              </label>
            </div>
            <span class="status-text" id="status-${s.id}-${i}">${presentText} · ${partText}</span>
          </td>`;
      }).join('');

      return `
        <tr class="${rowClass}">
          <td class="border p-2 text-center">${escapeHtml(s.id)}</td>
          <td class="border p-2">${escapeHtml(s.last_name)}</td>
          <td class="border p-2">${escapeHtml(s.first_name)}</td>
          <td class="border p-2">${escapeHtml(s.email)}</td>
          ${sessionsHtml}
          <td class="border p-2 text-center font-semibold">${ap}</td>
          <td class="border p-2 text-center">${absent}</td>
          <td class="border p-2 text-center font-semibold">${s.PA_total || 0}</td>
          <td class="border p-2 text-center">
            <button data-id="${s.id}" class="removeBtn px-2 py-1 text-sm rounded border text-red-600">Remove</button>
          </td>
        </tr>
      `;
    }).join('');

    // attach listeners
    document.querySelectorAll('.apToggle').forEach(el => {
      el.removeEventListener('change', onAPToggle);
      el.addEventListener('change', onAPToggle);
    });
    document.querySelectorAll('.paToggle').forEach(el => {
      el.removeEventListener('change', onPAToggle);
      el.addEventListener('change', onPAToggle);
    });
    document.querySelectorAll('.removeBtn').forEach(b => {
      b.removeEventListener('click', onRemove);
      b.addEventListener('click', onRemove);
    });
  }

  async function onAPToggle(e) {
    const id = e.target.dataset.id;
    const field = e.target.dataset.field; // e.g. S1
    const value = e.target.checked ? 1 : 0;
    try {
      const res = await apiPost('api/update_attendance.php', { student_id: id, field, value });
      if (!res.success) throw new Error(res.error || 'Update failed');
      await loadStudents();
    } catch (err) {
      alert('Could not update attendance: ' + err.message);
      loadStudents();
    }
  }

  async function onPAToggle(e) {
    const id = e.target.dataset.id;
    const field = e.target.dataset.field; // e.g. P1
    const value = e.target.checked ? 1 : 0;
    try {
      const res = await apiPost('api/update_attendance.php', { student_id: id, field, value });
      if (!res.success) throw new Error(res.error || 'Update failed');
      await loadStudents();
    } catch (err) {
      alert('Could not update participation: ' + err.message);
      loadStudents();
    }
  }

  async function onRemove(e) {
    const id = e.target.dataset.id;
    if (!confirm('Remove student ' + id + '?')) return;
    try {
      const res = await fetch('api/delete_student.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({ id })
      });
      const j = await res.json();
      if (!j.success) throw new Error(j.error || 'Delete failed');
      await loadStudents();
    } catch (err) {
      alert('Delete error: ' + err.message);
    }
  }

  // search / refresh / sorting handlers
  search.addEventListener('input', () => renderTable());
  refreshBtn.addEventListener('click', () => loadStudents());
  sortField.addEventListener('change', () => renderTable());
  sortDirBtn.addEventListener('click', () => {
    const cur = sortDirBtn.dataset.dir === 'asc' ? 'desc' : 'asc';
    sortDirBtn.dataset.dir = cur;
    sortDirBtn.textContent = cur === 'asc' ? 'Asc ↑' : 'Desc ↓';
    renderTable();
  });

  // helper to escape
  function escapeHtml(unsafe) {
    return String(unsafe).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;").replace(/'/g,"&#039;");
  }

  // initial load
  loadStudents();
});
