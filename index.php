<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="resources/css/styles.css">
  <title>Enrollment System</title>
</head>
<body>

<div class="container">

  <p class="page-title"> Student Enrollment System</p>

  <div class="tabs">
    <div class="tab active" onclick="showTab('students')">Students</div>
    <div class="tab" onclick="showTab('faculty')">Faculty</div>
    <div class="tab" onclick="showTab('subjects')">Subjects</div>
    <div class="tab" onclick="showTab('enrollment')">Enrollment</div>
  </div>


  <div id="tab-students" class="section active">
    <h2>Student Registration</h2>
    <div id="s-msg" class="msg"></div>

    <div class="form-row">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" id="s-name" placeholder="e.g. Juan Dela Cruz" />
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="text" id="s-email" placeholder="e.g. juan@email.com" />
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Course</label>
        <select id="s-course">
          <option value="">-- Select Course --</option>
          <option>BSIT</option>
          <option>BSCS</option>
          <option>BSIS</option>
          <option>BSCE</option>
        </select>
      </div>
      <div class="form-group">
        <label>Profile Picture</label>
        <input type="file" id="s-pic" accept="image/*" />
      </div>
    </div>

    <button class="btn btn-add" onclick="addStudent()">+ Add Student</button>
    <hr class="divider"/>

    <input class="search-bar" type="text" placeholder=" Search by name or email..." oninput="loadStudents(this.value)" />
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Photo</th>
          <th>Name</th>
          <th>Email</th>
          <th>Course</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="student-tbody"></tbody>
    </table>
  </div>


  <div id="tab-faculty" class="section">
    <h2>Faculty Management</h2>
    <div id="f-msg" class="msg"></div>

    <div class="form-row">
      <div class="form-group">
        <label>Name</label>
        <input type="text" id="f-name" placeholder="Faculty full name" />
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="text" id="f-email" placeholder="Faculty email" />
      </div>
    </div>

    <button class="btn btn-add" onclick="addFaculty()">+ Add Faculty</button>

    <table style="margin-top: 15px;">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Assigned Subjects</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="faculty-tbody"></tbody>
    </table>
  </div>


  <div id="tab-subjects" class="section">
    <h2>Subject Management</h2>
    <div id="sub-msg" class="msg"></div>

    <div class="form-row">
      <div class="form-group">
        <label>Subject Code</label>
        <input type="text" id="sub-code" placeholder="e.g. IT226" />
      </div>
      <div class="form-group">
        <label>Subject Name</label>
        <input type="text" id="sub-name" placeholder="e.g. Web Development" />
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Schedule</label>
        <input type="text" id="sub-sched" placeholder="e.g. MWF 8:00-9:30AM" />
      </div>
      <div class="form-group">
        <label>Assign Faculty</label>
        <select id="sub-faculty">
          <option value="">-- Assign Faculty --</option>
        </select>
      </div>
    </div>

    <button class="btn btn-add" onclick="addSubject()">+ Add Subject</button>

    <table style="margin-top: 15px;">
      <thead>
        <tr>
          <th>Code</th>
          <th>Subject Name</th>
          <th>Schedule</th>
          <th>Faculty</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="subject-tbody"></tbody>
    </table>
  </div>


  <div id="tab-enrollment" class="section">
    <h2>Enrollment</h2>
    <div id="e-msg" class="msg"></div>

    <div class="form-row">
      <div class="form-group">
        <label>Select Student</label>
        <select id="e-student">
          <option value="">-- Select Student --</option>
        </select>
      </div>
      <div class="form-group">
        <label>Select Subject</label>
        <select id="e-subject">
          <option value="">-- Select Subject --</option>
        </select>
      </div>
    </div>

    <button class="btn btn-add" onclick="enrollStudent()">Enroll Student</button>

    <table style="margin-top: 15px;">
      <thead>
        <tr>
          <th>#</th>
          <th>Student</th>
          <th>Course</th>
          <th>Subject</th>
          <th>Schedule</th>
          <th>Faculty</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="enroll-tbody"></tbody>
    </table>
  </div>

</div>

<script src="resources/js/script.js"></script>
</body>
</html>