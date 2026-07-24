<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('db.php');

if(isset($_POST['name'])){

    $name = $_POST['name'];
    $fathers_name = $_POST['fathers_name'];
    $mothers_name = $_POST['mothers_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $pass = $_POST['password'];
    $department = $_POST['department'];
    $course = $_POST['course'];
    $address = $_POST['address'];

    // hobbies array to string
    $hobbies = isset($_POST['hobbies']) ? implode(",", $_POST['hobbies']) : "";

    // FIX 2: Keep your column names but use backticks correctly
    $sql = "INSERT INTO test
    (`name`, `fathers name`, `mothers name`, `email`, `phone number`, `hobbies`, `gender`, `password`, `department`, `course`, `address`, `date and time`) 
    VALUES 
    ('$name', '$fathers_name', '$mothers_name', '$email', '$phone_number', '$hobbies', '$gender', '$pass', '$department', '$course', '$address', NOW())";

    // FIX 3: Use mysqli_query instead of $conn->query
    if(mysqli_query($conn, $sql)){
        echo "OK";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Student Form</title>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
body{
    font-family: Arial;
    background: linear-gradient(to right, #fbc2eb, #a6eedc);
}

form{
    background: white;
    padding: 25px;
    border-radius: 10px;
    width: 500px;
    margin: 50px auto;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

h1{
    text-align: center;
    color: #333;
}

input, select, textarea{
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

input[type="radio"], input[type="checkbox"]{
    width: auto;
}

button, input[type="submit"]{
    background: #6a5acd;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
}

button:hover, input[type="submit"]:hover{
    background: #483d8b;
}

.label{
    margin-top: 10px;
    font-weight: bold;
}

.checkbox-group{
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

</style>

</head>

<body>

<form method="POST" id="studentForm">

<h1>Student Registration Form</h1>
<h3>Please fill in the details below:</h3>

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

<br><br>
<button type="button" id="addAnother">Add Another</button>
<input type="submit" value="Submit">

</form>

<h2>Student Records</h2>
<div id="data-container">
    <table id="studentTable" border="1" style="width:100%; margin:20px auto; background:white;">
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

    $('#studentForm').on('submit', function(e){
        e.preventDefault();
        $.post('index.php', $(this).serialize(), function(response){
            loadData();
            alert('Data inserted successfully');
        });
    });

    $('#addAnother').on('click', function(){
        $('#studentForm')[0].reset();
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