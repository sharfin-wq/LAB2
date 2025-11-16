<!DOCTYPE html>
<html>
<head>
    <title>Student Registration & Course List</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background-color: #eef3ff;
        }

        h2 {
            text-align: center;
            color: #003366;
        }

        .box {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            width: 350px;
            margin: 20px auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input, button {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #003366;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: #0055aa;
        }

        #successMsg {
            background-color: #d7ffd9;
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
            color: #003300;
        }

        #errorMsg {
            color: red;
            margin-top: 10px;
            text-align: center;
        }

        ul {
            margin-top: 10px;
            padding-left: 20px;
        }

        li {
            margin-bottom: 5px;
        }

        .delBtn {
            background-color: red;
            color: white;
            padding: 4px 8px;
            border: none;
            border-radius: 4px;
            margin-left: 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <!-- REGISTRATION -->
    <h2>Student Registration</h2>

    <div class="box">
        <div id="errorMsg"></div>

        <label>Full Name:</label>
        <input type="text" id="fullName">

        <label>Email:</label>
        <input type="text" id="email">

        <label>Password:</label>
        <input type="password" id="password">

        <label>Confirm Password:</label>
        <input type="password" id="confirmPass">

        <button onclick="registerStudent()">Register</button>

        <div id="successMsg"></div>
    </div>

    <!-- COURSE REGISTRATION -->
    <h2>Course Registration</h2>

    <div class="box">
        <label>Course Name:</label>
        <input type="text" id="courseName">

        <button onclick="addCourse()">Add Course</button>

        <ul id="courseList"></ul>
    </div>

<script>

function registerStudent() {
    var name = document.getElementById("fullName").value.trim();
    var email = document.getElementById("email").value.trim();
    var pass = document.getElementById("password").value;
    var cpass = document.getElementById("confirmPass").value;

    var errorMsg = document.getElementById("errorMsg");
    var successMsg = document.getElementById("successMsg");

    errorMsg.innerHTML = "";
    successMsg.innerHTML = "";

    // VALIDATION
    if (name === "" || email === "" || pass === "" || cpass === "") {
        errorMsg.innerHTML = "All fields are required.";
        return;
    }

    if (!email.includes("@")) {
        errorMsg.innerHTML = "Invalid email format.";
        return;
    }

    if (pass !== cpass) {
        errorMsg.innerHTML = "Passwords do not match.";
        return;
    }

    // SUCCESS
    successMsg.innerHTML = `
        <strong>Registration Successful!</strong><br><br>
        Name: ${name}<br>
        Email: ${email}
    `;
}

function addCourse() {
    var courseInput = document.getElementById("courseName");
    var courseName = courseInput.value.trim();
    var courseList = document.getElementById("courseList");

    if (courseName === "") {
        alert("Enter a course name.");
        return;
    }

    // Create list item
    var li = document.createElement("li");
    li.textContent = courseName;

    // Delete button
    var del = document.createElement("button");
    del.textContent = "Delete";
    del.className = "delBtn";

    del.onclick = function() {
        courseList.removeChild(li);
    };

    li.appendChild(del);
    courseList.appendChild(li);

    courseInput.value = "";
}

</script>

</body>
</html>
