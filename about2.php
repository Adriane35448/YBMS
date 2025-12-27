<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>BSIT Student Yearbook Management System</title>
	<link rel="stylesheet" href="astyle.css">
	<style>
		body {
		    background: url('background.jpeg') no-repeat;
		    background-size: cover;
		    background-position: center;
		}
        .about-container .about-content {
            color: #fff;
        }
	</style>
</head>
<body>
	<header class="header">
	    <a href="dashboard.php" class="logo">
		    <ion-icon name="shield-checkmark-outline"></ion-icon>BSIT Student Yearbook Management System
	    </a>
	    <nav class="nav">
		    <a href="dashboard.php">Home</a>
		    <a href="mypage.php">Profile</a>
		    <a href="about2.php">About Us</a>
		    <a href="logout.php" onclick="return confirm('Are you sure you want to log out?')">Logout</a>
	    </nav>
	</header>

    <div class="about-container">
	    <div class="about-content">
	        <h2>About Us</h2>
	        <p>
		        Welcome to the BSIT Student Yearbook Management System. Our platform is designed to help students
		        easily manage and access their yearbooks. Whether you want to reminisce about your school days, find old
		        friends, or simply look back at the memories, our system provides a convenient and efficient way to do so.
	        </p>
	        <p>
		        Our mission is to create a seamless and enjoyable experience for all students and alumni. We strive to
		        make the process of accessing and managing yearbooks as simple as possible. Our team is dedicated to
		        providing the best service and support to ensure that your memories are preserved and easily accessible.
	        </p>
	        <p>
		        Thank you for choosing the BSIT Student Yearbook Management System. We hope you enjoy using our platform
		        and find it useful for all your yearbook needs.
	        </p>
		</div>
	</div>
		
    <div class="footer">
		<div class="top">
		    <div class="container">
		        <div class="textwidget">
		            <p>
		                <span class="address">
		                    University of Eastern Philippines | Bachelor of Science in Information Technology
		                    <br>
		                    Contact Us by 
                            <a href="mailto:signup@nwssuybms.edu">e-mail</a>
		                </span>
		                <span class="copyright">© 2025 BSIT Student Yearbook Management System. All Rights Reserved.</span>
		            </p>
		        </div>
		        <div class="social-links center-mobile">
		            <span class="followus">Follow Us</span>
		            <a href="#"><ion-icon name="logo-facebook"></ion-icon></a>
		            <a href="#"><ion-icon name="logo-instagram"></ion-icon></a>
		        </div>
		
		    </div>
		</div>
	</div>
		<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
		<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>

