<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>fetch data form database</title>
</head>
<body>
    <div id="data-container"></div>
    <script>
        $document.ready(function(){
            $.ajax({
                url: "fetchdata.php",
                type: "GET",
                dataType: 'json',
                success: function(data){
                    var html = '';
                    $.each(data, function(index, item){
                        html += '<p>' + item.name + '</p>';
                    });
                    $("#data-container").html(html);
                }
            });
        });
    </script>
        
</body>
</html> -->



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fetch Data from Database</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #fbc2eb, #a6eedc);
        }
        #data-container {
            margin: 20px;
        }
        #studentTable {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        #studentTable th, #studentTable td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        #studentTable th {
            background-color: #f2f2f2;
        }
        #addButton {
            margin: 20px;
            padding: 10px 20px;
            background: #6a5acd;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        #addButton:hover {
            background: #483d8b;
        }
        #formContainer {
            display: none;
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 500px;
            margin: 20px auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        form input, form select, form textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        form button {
            background: #6a5acd;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }
        form button:hover {
            background: #483d8b;
        }
        .label {
            margin-top: 10px;
            font-weight: bold;
        }
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
    </style>
</head>
<body>

    <button id="addButton">Add Student</button>

    <div id="formContainer">
        <h1>Student Registration Form</h1>
        <h3>Please fill in the details below:</h3>
        <form id="studentForm">
            <div class="label">Student Name:</div>
            <input type="text" name="name" required>

            <div class="label">Father's Name:</div>
            <input type="text" name="fathers_name">

            <div class="label">Mother's Name:</div>
            <input type="text" name="mothers_name">

            <div class="label">Email:</div>
            <input type="email" name="email">

            <div class="label">Phone Number:</div>
            <input type="text" name="phone_number">

            <div class="label">Hobbies:</div>
            <div class="checkbox-group">
                <label><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label>
                <label><input type="checkbox" name="hobbies[]" value="Music"> Music</label>
                <label><input type="checkbox" name="hobbies[]" value="Sports"> Sports</label>
                <label><input type="checkbox" name="hobbies[]" value="Travel"> Travel</label>
                <label><input type="checkbox" name="hobbies[]" value="Others"> Others</label>
            </div>

            <div class="label">Gender:</div>
            <input type="radio" name="gender" value="male"> Male
            <input type="radio" name="gender" value="female"> Female
            <input type="radio" name="gender" value="other"> Other

            <div class="label">Password:</div>
            <input type="password" name="password">

            <div class="label">Department:</div>
            <select name="department">
                <option value="">Select Department</option>
                <option>CSE</option>
                <option>ECE</option>
                <option>IT</option>
                <option>CIVIL</option>
                <option>EEE</option>
                <option>Others</option>
            </select>

            <div class="label">Course:</div>
            <select name="course">
                <option value="">Select Course</option>
                <option>Python</option>
                <option>Java</option>
                <option>C++</option>
                <option>Data Science</option>
                <option>Web Development</option>
            </select>

            <div class="label">Address:</div>
            <textarea name="address"></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>

    <h2>Student Records</h2>
    <div id="data-container">
        <table id="studentTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                    <th>Mother's Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Hobbies</th>
                    <th>Gender</th>
                    <th>Password</th>
                    <th>Department</th>
                    <th>Course</th>
                    <th>Address</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody id="tableBody">
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function(){
            loadData();

            $('#addButton').on('click', function(){
                $('#formContainer').toggle();
            });

            $('#studentForm').on('submit', function(e){
                e.preventDefault();
                $.ajax({
                    url: 'save.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response){
                        if (response.status === 'ok') {
                            loadData();
                            alert('Data inserted successfully');
                            $('#studentForm')[0].reset();
                            $('#formContainer').hide();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(){
                        alert('Failed to submit data. Please try again.');
                    }
                });
            });
        });

        function loadData(){
            $.ajax({
                url: "fetchdata.php",
                type: "GET",
                dataType: 'json',
                success: function(data){
                    var html = '';
                    $.each(data, function(index, item){
                        html += '<tr>';
                        html += '<td>' + (index + 1) + '</td>';
                        html += '<td>' + item.name + '</td>';
                        html += '<td>' + item["fathers name"] + '</td>';
                        html += '<td>' + item["mothers name"] + '</td>';
                        html += '<td>' + item.email + '</td>';
                        html += '<td>' + item["phone number"] + '</td>';
                        html += '<td>' + item.hobbies + '</td>';
                        html += '<td>' + item.gender + '</td>';
                        html += '<td>' + item.password + '</td>';
                        html += '<td>' + item.department + '</td>';
                        html += '<td>' + item.course + '</td>';
                        html += '<td>' + item.address + '</td>';
                        html += '<td>' + item["date and time"] + '</td>';
                        html += '</tr>';
                    });
                    $("#tableBody").html(html);
                }
            });
        }
    </script>

</body>
</html>


