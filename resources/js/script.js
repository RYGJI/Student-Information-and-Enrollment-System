var BASE_URL = '/Student-Information-And-Enrollment-System/';

function esc(str) {
  return String(str).replace(/'/g, "\\'");
}

function showTab(tab) {
  var tabNames = ['students', 'faculty', 'subjects', 'enrollment'];

  var tabButtons = document.querySelectorAll('.tab');
  for (var i = 0; i < tabButtons.length; i++) {
    if (tabNames[i] === tab) {
      tabButtons[i].classList.add('active');
    } else {
      tabButtons[i].classList.remove('active');
    }
  }

  var sections = document.querySelectorAll('.section');
  for (var j = 0; j < sections.length; j++) {
    sections[j].classList.remove('active');
  }

  document.getElementById('tab-' + tab).classList.add('active');

  if (tab === 'faculty')    loadFaculty();
  if (tab === 'subjects')   { loadFacultyDropdown('sub-faculty'); loadSubjects(); }
  if (tab === 'enrollment') loadEnrollSelects();
}

function showMsg(id, type, text) {
  var box = document.getElementById(id);
  box.className = 'msg ' + type;
  box.textContent = text;
  box.style.display = 'block';

  setTimeout(function() {
    box.style.display = 'none';
  }, 3000);
}

function ajax(url, data, callback) {
  var xhr = new XMLHttpRequest();
  var isGet = !data;

  xhr.open(isGet ? 'GET' : 'POST', url, true);

  if (!isGet) {
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  }

  xhr.onload = function() {
    if (xhr.status === 200) {
      try {
        var text = xhr.responseText;
        var start = text.indexOf('[');
        var start2 = text.indexOf('{');
        if (start2 !== -1 && (start === -1 || start2 < start)) start = start2;
        if (start > 0) text = text.substring(start);
        var result = JSON.parse(text);
        callback(result);
      } catch (e) {
        console.error('Server returned invalid JSON. Raw PHP response below:');
        console.error(xhr.responseText);
      }
    } else {
      console.error('HTTP ' + xhr.status + ' error hitting: ' + url);
    }
  };

  xhr.send(data ? makeQuery(data) : null);
}

function makeQuery(obj) {
  var parts = [];
  for (var key in obj) {
    parts.push(encodeURIComponent(key) + '=' + encodeURIComponent(obj[key]));
  }
  return parts.join('&');
}

function avatarSvg() {
  return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='38' height='38' viewBox='0 0 38 38'%3E%3Ccircle cx='19' cy='19' r='19' fill='%23ddd'/%3E%3Ccircle cx='19' cy='15' r='7' fill='%23aaa'/%3E%3Cellipse cx='19' cy='32' rx='11' ry='8' fill='%23aaa'/%3E%3C/svg%3E";
}

function loadStudents(search) {
  search = search || '';
  ajax(BASE_URL + 'views/crud.php?action=get_students&search=' + encodeURIComponent(search), null, function(data) {
    var tbody = document.getElementById('student-tbody');

    if (data.length === 0) {
      tbody.innerHTML = '<tr class="empty-row"><td colspan="6">No students found.</td></tr>';
      return;
    }

    var html = '';
    for (var i = 0; i < data.length; i++) {
      var s = data[i];
      var pic = s.profile_pic
        ? BASE_URL + 'public/images/' + s.profile_pic
        : avatarSvg();

      html +=
        '<tr id="row-s-' + s.id + '">' +
        '<td>' + s.id + '</td>' +
        '<td><img class="table-pic" src="' + pic + '" alt="pic" onerror="this.onerror=null;this.src=\'' + avatarSvg() + '\'"></td>' +
        '<td>' + s.name + '</td>' +
        '<td>' + s.email + '</td>' +
        '<td>' + s.course + '</td>' +
        '<td>' +
          '<button class="btn btn-edit" onclick="editStudentRow(' + s.id + ',\'' + esc(s.name) + '\',\'' + esc(s.email) + '\',\'' + s.course + '\')">Edit</button>' +
          '<button class="btn btn-delete" onclick="deleteStudent(' + s.id + ')">Delete</button>' +
        '</td>' +
        '</tr>';
    }
    tbody.innerHTML = html;
  });
}

function addStudent() {
  var name    = document.getElementById('s-name').value.trim();
  var email   = document.getElementById('s-email').value.trim();
  var course  = document.getElementById('s-course').value;
  var picFile = document.getElementById('s-pic').files[0];

  if (!name || !email || !course) {
    showMsg('s-msg', 'error', 'Please fill in all fields.');
    return;
  }

  if (picFile) {
    var formData = new FormData();
    formData.append('action', 'upload_pic');
    formData.append('profile_pic', picFile);

    var xhr = new XMLHttpRequest();
    xhr.open('POST', BASE_URL + 'views/crud.php', true);
    xhr.onload = function() {
      try {
        var text = xhr.responseText;
        var start = text.indexOf('{');
        if (start > 0) text = text.substring(start);
        var res = JSON.parse(text);
        if (res.status === 'success') {
          saveStudentData(name, email, course, res.filename);
        } else {
          showMsg('s-msg', 'error', res.message);
        }
      } catch (e) {
        console.error('Upload error - raw PHP response:', xhr.responseText);
      }
    };
    xhr.send(formData);
  } else {
    saveStudentData(name, email, course, '');
  }
}

function saveStudentData(name, email, course, filename) {
  ajax(BASE_URL + 'views/crud.php', { action: 'add_student', name: name, email: email, course: course, profile_pic: filename }, function(res) {
    showMsg('s-msg', res.status, res.message);
    if (res.status === 'success') {
      document.getElementById('s-name').value = '';
      document.getElementById('s-email').value = '';
      document.getElementById('s-course').value = '';
      document.getElementById('s-pic').value = '';
      loadStudents();
    }
  });
}

function editStudentRow(id, name, email, course) {
  var courses = ['BSIT', 'BSCS', 'BSIS', 'BSCE'];
  var options = '';
  for (var i = 0; i < courses.length; i++) {
    var selected = courses[i] === course ? ' selected' : '';
    options += '<option' + selected + '>' + courses[i] + '</option>';
  }

  document.getElementById('row-s-' + id).innerHTML =
    '<td>' + id + '</td>' +
    '<td></td>' +
    '<td><input class="inline-input" id="en-name-' + id + '" value="' + name + '"/></td>' +
    '<td><input class="inline-input" id="en-email-' + id + '" value="' + email + '"/></td>' +
    '<td><select class="inline-input" id="en-course-' + id + '">' + options + '</select></td>' +
    '<td>' +
      '<button class="btn btn-save" onclick="saveStudent(' + id + ')">Save</button>' +
      '<button class="btn btn-cancel" onclick="loadStudents()">Cancel</button>' +
    '</td>';
}

function saveStudent(id) {
  var name   = document.getElementById('en-name-' + id).value.trim();
  var email  = document.getElementById('en-email-' + id).value.trim();
  var course = document.getElementById('en-course-' + id).value;

  ajax(BASE_URL + 'views/crud.php', { action: 'update_student', id: id, name: name, email: email, course: course }, function(res) {
    showMsg('s-msg', res.status, res.message);
    loadStudents();
  });
}

function deleteStudent(id) {
  if (!confirm('Are you sure you want to delete this student?')) return;

  ajax(BASE_URL + 'views/crud.php', { action: 'delete_student', id: id }, function(res) {
    showMsg('s-msg', res.status, res.message);
    loadStudents();
  });
}

function loadFaculty() {
  ajax(BASE_URL + 'views/crud.php?action=get_faculty', null, function(data) {
    var tbody = document.getElementById('faculty-tbody');

    if (data.length === 0) {
      tbody.innerHTML = '<tr class="empty-row"><td colspan="5">No faculty added yet.</td></tr>';
      return;
    }

    var html = '';
    for (var i = 0; i < data.length; i++) {
      var f = data[i];
      var subjects = f.subject_count > 0 ? f.subject_count + ' subject(s)' : '-';

      html +=
        '<tr id="row-f-' + f.id + '">' +
        '<td>' + f.id + '</td>' +
        '<td>' + f.name + '</td>' +
        '<td>' + f.email + '</td>' +
        '<td>' + subjects + '</td>' +
        '<td>' +
          '<button class="btn btn-edit" onclick="editFacultyRow(' + f.id + ',\'' + esc(f.name) + '\',\'' + esc(f.email) + '\')">Edit</button>' +
          '<button class="btn btn-delete" onclick="deleteFaculty(' + f.id + ')">Delete</button>' +
        '</td>' +
        '</tr>';
    }
    tbody.innerHTML = html;
  });
}

function loadFacultyDropdown(selectId) {
  ajax(BASE_URL + 'views/crud.php?action=get_faculty', null, function(data) {
    var sel = document.getElementById(selectId);
    if (!sel) return;

    var currentVal = sel.value;
    sel.innerHTML = '<option value="">-- Assign Faculty --</option>';

    for (var i = 0; i < data.length; i++) {
      var selected = currentVal == data[i].id ? ' selected' : '';
      sel.innerHTML += '<option value="' + data[i].id + '"' + selected + '>' + data[i].name + '</option>';
    }
  });
}

function addFaculty() {
  var name  = document.getElementById('f-name').value.trim();
  var email = document.getElementById('f-email').value.trim();

  if (!name || !email) {
    showMsg('f-msg', 'error', 'Please fill in all fields.');
    return;
  }

  ajax(BASE_URL + 'views/crud.php', { action: 'add_faculty', name: name, email: email }, function(res) {
    showMsg('f-msg', res.status, res.message);
    if (res.status === 'success') {
      document.getElementById('f-name').value = '';
      document.getElementById('f-email').value = '';
      loadFaculty();
    }
  });
}

function editFacultyRow(id, name, email) {
  document.getElementById('row-f-' + id).innerHTML =
    '<td>' + id + '</td>' +
    '<td><input class="inline-input" id="ef-name-' + id + '" value="' + name + '"/></td>' +
    '<td><input class="inline-input" id="ef-email-' + id + '" value="' + email + '"/></td>' +
    '<td></td>' +
    '<td>' +
      '<button class="btn btn-save" onclick="saveFaculty(' + id + ')">Save</button>' +
      '<button class="btn btn-cancel" onclick="loadFaculty()">Cancel</button>' +
    '</td>';
}

function saveFaculty(id) {
  var name  = document.getElementById('ef-name-' + id).value.trim();
  var email = document.getElementById('ef-email-' + id).value.trim();

  ajax(BASE_URL + 'views/crud.php', { action: 'update_faculty', id: id, name: name, email: email }, function(res) {
    showMsg('f-msg', res.status, res.message);
    loadFaculty();
  });
}

function deleteFaculty(id) {
  if (!confirm('Delete this faculty member?')) return;

  ajax(BASE_URL + 'views/crud.php', { action: 'delete_faculty', id: id }, function(res) {
    showMsg('f-msg', res.status, res.message);
    loadFaculty();
  });
}

function loadSubjects(callback) {
  ajax(BASE_URL + 'views/crud.php?action=get_subjects', null, function(data) {
    var tbody = document.getElementById('subject-tbody');

    if (tbody) {
      if (data.length === 0) {
        tbody.innerHTML = '<tr class="empty-row"><td colspan="5">No subjects added yet.</td></tr>';
      } else {
        var html = '';
        for (var i = 0; i < data.length; i++) {
          var s = data[i];
          html +=
            '<tr id="row-sub-' + s.id + '">' +
            '<td>' + s.code + '</td>' +
            '<td>' + s.name + '</td>' +
            '<td>' + s.schedule + '</td>' +
            '<td>' + s.faculty_name + '</td>' +
            '<td>' +
              '<button class="btn btn-edit" onclick="editSubjectRow(' + s.id + ',\'' + esc(s.name) + '\',\'' + esc(s.schedule) + '\',' + s.faculty_id + ')">Edit</button>' +
              '<button class="btn btn-delete" onclick="deleteSubject(' + s.id + ')">Delete</button>' +
            '</td>' +
            '</tr>';
        }
        tbody.innerHTML = html;
      }
    }

    if (callback) callback(data);
  });
}

function addSubject() {
  var code      = document.getElementById('sub-code').value.trim();
  var name      = document.getElementById('sub-name').value.trim();
  var sched     = document.getElementById('sub-sched').value.trim();
  var facultyId = document.getElementById('sub-faculty').value;

  if (!code || !name || !sched || !facultyId) {
    showMsg('sub-msg', 'error', 'All fields are required.');
    return;
  }

  ajax(BASE_URL + 'views/crud.php', { action: 'add_subject', code: code, name: name, sched: sched, faculty_id: facultyId }, function(res) {
    showMsg('sub-msg', res.status, res.message);
    if (res.status === 'success') {
      document.getElementById('sub-code').value = '';
      document.getElementById('sub-name').value = '';
      document.getElementById('sub-sched').value = '';
      document.getElementById('sub-faculty').value = '';
      loadSubjects();
    }
  });
}

function editSubjectRow(id, name, sched, facultyId) {
  ajax(BASE_URL + 'views/crud.php?action=get_faculty', null, function(faculty) {
    var options = '';
    for (var i = 0; i < faculty.length; i++) {
      var selected = faculty[i].id == facultyId ? ' selected' : '';
      options += '<option value="' + faculty[i].id + '"' + selected + '>' + faculty[i].name + '</option>';
    }

    var row = document.getElementById('row-sub-' + id);
    var code = row.querySelector('td').textContent;

    row.innerHTML =
      '<td>' + code + '</td>' +
      '<td><input class="inline-input" id="esub-name-' + id + '" value="' + name + '"/></td>' +
      '<td><input class="inline-input" id="esub-sched-' + id + '" value="' + sched + '"/></td>' +
      '<td><select class="inline-input" id="esub-faculty-' + id + '"><option value="">--</option>' + options + '</select></td>' +
      '<td>' +
        '<button class="btn btn-save" onclick="saveSubject(' + id + ')">Save</button>' +
        '<button class="btn btn-cancel" onclick="loadSubjects()">Cancel</button>' +
      '</td>';
  });
}

function saveSubject(id) {
  var name      = document.getElementById('esub-name-' + id).value.trim();
  var sched     = document.getElementById('esub-sched-' + id).value.trim();
  var facultyId = document.getElementById('esub-faculty-' + id).value;

  ajax(BASE_URL + 'views/crud.php', { action: 'update_subject', id: id, name: name, sched: sched, faculty_id: facultyId }, function(res) {
    showMsg('sub-msg', res.status, res.message);
    loadSubjects();
  });
}

function deleteSubject(id) {
  if (!confirm('Delete this subject?')) return;

  ajax(BASE_URL + 'views/crud.php', { action: 'delete_subject', id: id }, function(res) {
    showMsg('sub-msg', res.status, res.message);
    loadSubjects();
  });
}

function loadEnrollSelects() {
  ajax(BASE_URL + 'views/crud.php?action=get_students', null, function(students) {
    var sel = document.getElementById('e-student');
    sel.innerHTML = '<option value="">-- Select Student --</option>';
    for (var i = 0; i < students.length; i++) {
      sel.innerHTML += '<option value="' + students[i].id + '">' + students[i].name + ' (' + students[i].course + ')</option>';
    }
  });

  loadSubjects(function(subjects) {
    var sel = document.getElementById('e-subject');
    sel.innerHTML = '<option value="">-- Select Subject --</option>';
    for (var i = 0; i < subjects.length; i++) {
      sel.innerHTML += '<option value="' + subjects[i].id + '">' + subjects[i].code + ' - ' + subjects[i].name + '</option>';
    }
  });

  loadEnrollments();
}

function enrollStudent() {
  var studentId = document.getElementById('e-student').value;
  var subjectId = document.getElementById('e-subject').value;

  if (!studentId || !subjectId) {
    showMsg('e-msg', 'error', 'Please select a student and a subject.');
    return;
  }

  ajax(BASE_URL + 'views/crud.php', { action: 'enroll', student_id: studentId, subject_id: subjectId }, function(res) {
    showMsg('e-msg', res.status, res.message);
    if (res.status === 'success') {
      loadEnrollments();
    }
  });
}

function loadEnrollments() {
  ajax(BASE_URL + 'views/crud.php?action=get_enrollments', null, function(data) {
    var tbody = document.getElementById('enroll-tbody');

    if (data.length === 0) {
      tbody.innerHTML = '<tr class="empty-row"><td colspan="7">No enrollments yet.</td></tr>';
      return;
    }

    var html = '';
    for (var i = 0; i < data.length; i++) {
      var e = data[i];
      html +=
        '<tr>' +
        '<td>' + (i + 1) + '</td>' +
        '<td>' + e.student_name + '</td>' +
        '<td>' + e.course + '</td>' +
        '<td>' + e.code + ' - ' + e.subject_name + '</td>' +
        '<td>' + e.schedule + '</td>' +
        '<td>' + e.faculty_name + '</td>' +
        '<td><button class="btn btn-delete" onclick="removeEnrollment(' + e.id + ')">Remove</button></td>' +
        '</tr>';
    }
    tbody.innerHTML = html;
  });
}

function removeEnrollment(id) {
  if (!confirm('Remove this enrollment record?')) return;

  ajax(BASE_URL + 'views/crud.php', { action: 'remove_enrollment', id: id }, function(res) {
    showMsg('e-msg', res.status, res.message);
    loadEnrollments();
  });
}

window.addEventListener('DOMContentLoaded', function() {
  loadStudents();
  loadFacultyDropdown('sub-faculty');
});