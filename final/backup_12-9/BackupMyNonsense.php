<!-- <!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <meta name="description" content="Event Request Form">
    <meta name="keywords" content="Event Request Form">
	<title>Event Request Form</title>
    <link rel="shortcut icon" href="images/favicon-32x32.png">
    <link rel="stylesheet" href="styles/normalize.css">
	<link rel="stylesheet" href="styles/contact.css">
</head>

<body>
	    <h1>Email Confirmation</h1>
		<fieldset>
        	<legend>Contact Information</legend>
          
    	<label for="first_name">First Name:</label>
			<input type="text" name="first_name" id="first_name" value="<?php echo $_REQUEST['first_name'] ?>" disabled><br>

			<label for="last_name">Last Name:</label>
			<input type="text" name="last_name" id="last_name" value="<?php echo $_REQUEST['last_name'] ?>" disabled><br>

      <label for="email">Email Address:</label>
      <input type="email" name="email" id="email" value="<?php echo $_REQUEST['email'] ?>" disabled><br>

			<label for="phone">Phone Number:</label>
			<input type="tel" name="phone" id="phone" value="<?php echo $_REQUEST['phone'] ?>" disabled><br>

      <legend>Address</legend>
      <label for="address">Street Address:</label>
      <input type="text" name="address" id="address" value="<?php echo $_REQUEST['address'] ?>" disabled><br>

      <label for="city">City:</label>
      <input type="text" name="city" id="city" value="<?php echo $_REQUEST['city'] ?>" disabled><br>

      <label for="state">State:</label>
      <input type="text" name="state" id="state" value="<?php echo $_REQUEST['state'] ?>" disabled><br>

      <label for="zip">Zip Code:</label>
      <input type="text" name="zip" id="zip" value="<?php echo $_REQUEST['zip'] ?>" disabled><br>

		</fieldset>

		<fieldset>
    		<legend>Event Information</legend>
			<label for="reservation_date">Reservation Date:</label>
			<input type="date" name="reservation_date" id="reservation_date" value="<?php echo $_REQUEST['reservation_date'] ?>" disabled><br>

			<label for="subject">Subject:</label>
			<input type="text" name="subject" id="subject" value="<?php echo $_REQUEST['subject'] ?>" disabled><br>

			<label for="Message">Message:</label>
			<textarea id="message" name="message" rows="4" disabled><?php echo $_REQUEST['message'] ?></textarea>
		</fieldset>

    <fieldset>
    <legend>Event Listing</legend>

			<label for="description">Additional Information:</label>
			<textarea id="description" name="description" rows="4" disabled><?php echo $_REQUEST['description'] ?></textarea>

    </fieldset>
      
			<label for="add_info">Additional Information:</label>
			<textarea id="add_info" name="add_info" rows="4" disabled><?php echo $_REQUEST['add_info'] ?></textarea>

    </fieldset> -->
