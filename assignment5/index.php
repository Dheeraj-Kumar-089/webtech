<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            color: #334155;
            margin: 0;
            padding: 25px;
        }
        .container {
            max-width: 1050px;
            margin: 0 auto;
        }
        .box {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #2563eb;
        }
        .header-box h1 {
            margin: 0 0 4px 0;
            font-size: 22px;
            color: #1e293b;
            font-weight: 600;
        }
        .header-box p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }
        .badge {
            background-color: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 0px;
            border: 1px solid #bfdbfe;
            font-size: 13px;
        }
        h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 17px;
            color: #1e293b;
            font-weight: 600;
        }
        
        /* Add Student Form - In One Row */
        .form-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 14px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .form-group label {
            font-size: 13px;
            font-weight: 500;
            color: #475569;
        }
        input[type="text"],
        input[type="number"],
        select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 0px;
            background-color: #fff;
            color: #1e293b;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .radio-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 38px;
        }
        .radio-wrap label {
            font-size: 14px;
            font-weight: normal;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            margin: 0;
        }
        .radio-wrap input[type="radio"] {
            margin: 0;
            cursor: pointer;
        }

        /* Buttons */
        .btn {
            padding: 8px 16px;
            border-radius: 0px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background-color 0.15s, border-color 0.15s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
        }
        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        .btn-dark {
            background-color: #1e293b;
            color: #ffffff;
        }
        .btn-dark:hover {
            background-color: #0f172a;
        }
        .btn-edit {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 4px 10px;
            font-size: 13px;
            height: auto;
            border-radius: 0px;
            cursor: pointer;
        }
        .btn-edit:hover {
            background-color: #e2e8f0;
            color: #0f172a;
        }
        .btn-delete {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 4px 10px;
            font-size: 13px;
            height: auto;
            border-radius: 0px;
            cursor: pointer;
            margin-left: 4px;
        }
        .btn-delete:hover {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .msg {
            color: #16a34a;
            font-size: 14px;
            font-weight: 500;
            margin-left: 8px;
            align-self: center;
        }

        /* Search Bar */
        .search-container {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        .search-input {
            width: 280px;
        }
        .search-hint {
            font-size: 13px;
            color: #64748b;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            text-align: left;
        }
        th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
            padding: 11px 14px;
            cursor: pointer;
            user-select: none;
        }
        th:hover {
            background-color: #f1f5f9;
            color: #1e293b;
        }
        td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }
        tr:hover td {
            background-color: #f8fafc;
        }

        /* Status badge */
        .status-tag {
            display: inline-block;
            padding: 2px 8px;
            font-size: 12px;
            font-weight: 500;
            border-radius: 0px;
        }
        .status-regular {
            background-color: #dcfce7;
            color: #15803d;
        }
        .status-private {
            background-color: #fef3c7;
            color: #b45309;
        }

        /* Grade Summary Card */
        .stats-card {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        .stat-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 16px;
            border-radius: 0px;
        }
        .stat-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 600;
        }
        .stat-val {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="box header-box">
        <div>
            <h1>Student Records</h1>
        </div>
        <div>
            <span class="badge">Roll No: 2024CSB089</span>
        </div>
    </div>

    <!-- Q4: Add Student Form (In One Row) -->
    <div class="box">
        <h3>Add Student</h3>
        <form id="addForm" onsubmit="return false;">
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" placeholder="Student name" style="width: 170px;" required>
                </div>

                <div class="form-group">
                    <label for="course">Course</label>
                    <select id="course" style="width: 120px;">
                        <option value="B.Tech">B.Tech</option>
                        <option value="B.Sc">B.Sc</option>
                        <option value="B.Com">B.Com</option>
                        <option value="B.A.">B.A.</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="books_read">Books Read</label>
                    <input type="number" id="books_read" placeholder="Count" min="0" style="width: 100px;" required>
                </div>

                <div class="form-group">
                    <label for="marks">Marks</label>
                    <input type="number" step="0.01" id="marks" placeholder="0 - 100" min="0" max="100" style="width: 110px;" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <div class="radio-wrap">
                        <label><input type="radio" name="status" value="Regular" checked> Regular</label>
                        <label><input type="radio" name="status" value="Private"> Private</label>
                    </div>
                </div>

                <input type="hidden" id="added_by" value="admin">

                <div class="form-group">
                    <button type="button" class="btn btn-primary" onclick="addStudent()">Add Student</button>
                </div>

                <span id="msg" class="msg"></span>
            </div>
        </form>
    </div>

    <!-- Q3 + Q5 + Bonus Q7 + Bonus Q8: Student Table & Live Search -->
    <div class="box">
        <h3>Student List</h3>
        <div class="search-container">
            <input type="text" id="searchBox" class="search-input" placeholder="Search by name, course, status..." oninput="searchStudents()">
            <span class="search-hint">&#8597; Click column headers to sort</span>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th onclick="sortTable('id')">ID &#8597;</th>
                    <th onclick="sortTable('name')">Name &#8597;</th>
                    <th onclick="sortTable('course')">Course &#8597;</th>
                    <th onclick="sortTable('books_read')">Books Read &#8597;</th>
                    <th onclick="sortTable('marks')">Marks &#8597;</th>
                    <th onclick="sortTable('status')">Status &#8597;</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="studentTableBody">
                <tr><td colspan="7">Loading...</td></tr>
            </tbody>
        </table>
    </div>

    <!-- Q6: Grades & Statistics -->
    <div class="box">
        <h3>Grade Summary & Calculation</h3>
        <button class="btn btn-dark" onclick="loadGrades()">Calculate Grades</button>
        <div id="gradeDiv" style="margin-top: 15px;"></div>
    </div>
</div>

<script>
    var currentSort = 'id';
    var sortAsc = true;

    window.onload = function() {
        loadStudents();
    };

    function loadStudents() {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'fetch.php', true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var data = JSON.parse(xhr.responseText);
                renderTable(data);
            }
        };
        xhr.send();
    }

    function renderTable(data) {
        var tbody = document.getElementById('studentTableBody');
        tbody.innerHTML = '';
        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; color: #94a3b8; padding: 20px;">No students found</td></tr>';
            return;
        }
        for (var i = 0; i < data.length; i++) {
            var r = data[i];
            var statusClass = (r.status === 'Regular') ? 'status-regular' : 'status-private';
            tbody.innerHTML += '<tr>' +
                '<td>' + r.id + '</td>' +
                '<td><strong>' + r.name + '</strong></td>' +
                '<td>' + r.course + '</td>' +
                '<td>' + r.books_read + '</td>' +
                '<td>' + r.marks + '</td>' +
                '<td><span class="status-tag ' + statusClass + '">' + r.status + '</span></td>' +
                '<td>' +
                    '<button class="btn-edit" onclick="editStudent(' + r.id + ',\'' + r.name + '\',\'' + r.course + '\',' + r.books_read + ',' + r.marks + ',\'' + r.status + '\')">Edit</button>' +
                    '<button class="btn-delete" onclick="deleteStudent(' + r.id + ')">Delete</button>' +
                '</td>' +
                '</tr>';
        }
    }

    function searchStudents() {
        var q = document.getElementById('searchBox').value;
        var order = sortAsc ? 'asc' : 'desc';
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'search.php?q=' + encodeURIComponent(q) + '&sort=' + currentSort + '&order=' + order, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var data = JSON.parse(xhr.responseText);
                renderTable(data);
            }
        };
        xhr.send();
    }

    function addStudent() {
        var name = document.getElementById('name').value.trim();
        var marks = document.getElementById('marks').value.trim();
        var books = document.getElementById('books_read').value.trim();
        var course = document.getElementById('course').value;
        var status = document.querySelector('input[name="status"]:checked').value;
        var added_by = document.getElementById('added_by').value;

        if (!name || marks === '' || books === '') {
            alert('Please fill out all fields before submitting.');
            return;
        }

        var params = 'name=' + encodeURIComponent(name) + 
                     '&marks=' + encodeURIComponent(marks) + 
                     '&books_read=' + encodeURIComponent(books) + 
                     '&course=' + encodeURIComponent(course) + 
                     '&status=' + encodeURIComponent(status) + 
                     '&added_by=' + encodeURIComponent(added_by);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'insert.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                document.getElementById('msg').innerHTML = "&#10003; Student added successfully!";
                setTimeout(function(){ document.getElementById('msg').innerHTML = ""; }, 3000);
                
                // Clear inputs
                document.getElementById('name').value = '';
                document.getElementById('marks').value = '';
                document.getElementById('books_read').value = '';

                loadStudents();
            }
        };
        xhr.send(params);
    }

    function loadGrades() {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'grades.php', true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var data = JSON.parse(xhr.responseText);
                var html = '<div class="stats-card">' +
                    '<div class="stat-item"><div class="stat-label">Total Marks</div><div class="stat-val">' + data.total + '</div></div>' +
                    '<div class="stat-item"><div class="stat-label">Average Marks</div><div class="stat-val">' + data.avg + '</div></div>' +
                    '</div>';
                
                html += '<table><thead><tr><th>Name</th><th>Marks</th><th>Grade</th></tr></thead><tbody>';
                for (var i = 0; i < data.records.length; i++) {
                    var g = data.records[i];
                    html += '<tr><td>' + g.name + '</td><td>' + g.marks + '</td><td><strong>' + g.grade + '</strong></td></tr>';
                }
                html += '</tbody></table>';
                document.getElementById('gradeDiv').innerHTML = html;
            }
        };
        xhr.send();
    }

    function deleteStudent(id) {
        if (confirm("Are you sure you want to delete this student record?")) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'delete.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    loadStudents();
                }
            };
            xhr.send('id=' + id);
        }
    }

    function editStudent(id, name, course, books_read, marks, status) {
        var n = prompt("Name:", name);
        if (n == null) return;
        var m = prompt("Marks:", marks);
        if (m == null) return;
        var b = prompt("Books Read:", books_read);
        if (b == null) return;
        
        var params = 'id=' + id + '&name=' + encodeURIComponent(n) + '&course=' + encodeURIComponent(course) + '&books_read=' + encodeURIComponent(b) + '&marks=' + encodeURIComponent(m) + '&status=' + encodeURIComponent(status);
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'update.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                loadStudents();
            }
        };
        xhr.send(params);
    }

    function sortTable(col) {
        if (currentSort == col) {
            sortAsc = !sortAsc;
        } else {
            currentSort = col;
            sortAsc = true;
        }
        searchStudents();
    }
</script>
</body>
</html>
