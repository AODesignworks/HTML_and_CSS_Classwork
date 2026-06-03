<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title> Pizza Pros | Food and Events</title>
        <meta name="description" content="Since 1985 Pizza Pros has served Kansas customers. Now with three locations, we offer catering, event space, and convenient dinig, we take pizza professionally">
        <link rel="stylesheet" href="../styles/main.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Racing+Sans+One&display=swap" rel="stylesheet">
        <link rel="icon" href="../images/favicon-32x32.png">
        </head>
    <body>
        <header>
            <a href="../index.html"> <img src="../images/PizzaProLogo2.png" alt="Pizza Pros Logo" height= 150px ></a>
            <div>
                <a href="../cart.html" title="your order"> <img src="../images/grocery-store.png" alt="cart"></a>
                <div class="order_items" >
                    <pre>Your Order:

Pizza 1(1-topping)  $5.99
Crust:
thin
Toppings:
Pepperoni

Pizza 2(1-topping)  $5.99
Crust:
thin
Toppings:
Sausage
Mozzarella(extra)   $1.00
Sauce(none)

Total(pre-tax)      11.99 </pre>
<button>Reset</button>
<button onclick="window.location.href='cart.html'">Check Out</button>
                </div>
            </div>  
            <nav id="nav_menu">
                <ul>
                    <li><a href="../order.html">Order</a>
                        <ul>
                            <li><a href="../deals.html">Deals</a></li>
                        </ul>
                    </li>
                    <li><a href="../events/events.html">Events</a>
                        <ul>
                            <li><a href="../account.html#events">My Events</a></li>
                            <li><a href="../events/book_events.html">Book Event</a></li>
                        </ul>
                    </li>
                    <li><a href="../info.html">Info</a>
                        <ul>
                            <li><a href="../nutrition.html">Nutrition</a></li>
                        </ul>
                    </li>
                    <li><a href="../account.html">Account</a>
                    </li>
                </ul></nav>
        </header>
        <h2 class="pageTitle">Book Events</h2>
        <main>
            <div name="event_form" id="event_form">
                <p>Pizza Pros is committed to providing an amazing experience for whatever event you’re having. From birthdays to concerts, we strive to make your event a success.<br><br>

                    Below you will find the request form for events registration. Please fill it out with all relevant information. The more details you can provide, the smoother every step of your event will be. We cannot guarantee that we will be able to accommodate your request, but we will try our best to work with you to find a time and location that will work for you.<br><br>
                    
                    Note: The submission of this form does not constitute a contract, but acts as a request for a quote for an event space reservation. You will be contacted with a formal quote. All requests are subject to availability and our ability to accommodate your request.</p>
                <button type="reset">Reset Information</button>
                <fieldset>
                    <legend>Contact Information</legend>
                    <label for="first_name">First Name:</label>
                    <input type="text" name="first_name" id="first_name" value="<?php echo $_REQUEST['first_name'] ?>" disabled>

                    <label for="last_name">Last Name:</label>
                    <input type="tel" name="last_name" id="last_name" value="<?php echo $_REQUEST['last_name'] ?>" disabled><br><br>
                    
                    <label for="phone">Phone Number:</label>
                    <input type="text" name="phone" id="phone" value="<?php echo $_REQUEST['phone'] ?>" disabled >
                    
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" value="<?php echo $_REQUEST['email'] ?>" disabled><br><br>

                    <label>Address:</label><br>
                    <label for="address">Street Address:</label>
                    <input type="text" name="address" id="address" value="<?php echo $_REQUEST['address'] ?>" disabled>

                                        
                    <label for="city">City:</label>
                    <input type="text" name="city" id="city" value="<?php echo $_REQUEST['city'] ?>" disabled><br>

                    <label for="Address">State:</label>
                    <input type="text" name="state" id="state" value="<?php echo $_REQUEST['state'] ?>" disabled></input>
                    <label for="zip">Zip Code:</label>
                    <input type="text" name="zip" id="zip" pattern="\d{5}([\-]\d{4})?" value="<?php echo $_REQUEST['zip'] ?>" disabled>
                </fieldset>
                <fieldset>
                    <legend>Event Information</legend>
                    <label for="Event Name">Event Name:</label>
                    <input type="text" name="Event Name" id="Event Name" value="<?php echo $_REQUEST['Event Name'] ?>" disabled><br><br>

                    <label for="date">Date:</label> &nbsp;
                    <input type="date" name="date" id="date" value="<?php echo $_REQUEST['date'] ?>" disabled>

                    <label for="timestart">Starting Time:</label>
                    <input type="time" name="time" id="timestart" value="<?php echo $_REQUEST['timestart'] ?>" disabled>

                    <label for="timeend">Ending Time:</label>
                    <input type="time" name="timeend" id="timeend" value="<?php echo $_REQUEST['timeend'] ?>" disabled>

                    <fieldset>
                        <legend>Event Space</legend>
                        <label for="location">Location: </label>
                        <input type="text" name="location" id="location" value="<?php echo $_REQUEST['location'] ?>" disabled>
                        </input><br><br>
                        <label for="space_requirement">Space Needed For Event:</label><br>
                        <label for="table">Table</label>
                        <input type="radio" name="space_requirement" id="table" value="table" value="<?php echo $_REQUEST['table'] ?>" disabled>
                        <label for="events_area">Events Area</label>
                        <input type="radio" name="space_requirement" id="events_area" value="events_area" value="<?php echo $_REQUEST['events_area'] ?>" disabled>
                        <label for="entire_restaraunt">Entire Restaraunt</label>
                        <input type="radio" name="space_requirement" id="entire_restaraunt" value="entire_restaraunt" value="<?php echo $_REQUEST['entire_restaraunt'] ?>" disabled><br><br>
                        <label for="public">Public or Privat Event:</label><br>
                        <label for="public_event">Public</label>
                        <input type="radio" name="public_event" id="public" value="public" value="<?php echo $_REQUEST['public'] ?>" disabled>
                        <label for="private_event">Private</label>
                        <input type="radio" name="public_event" id="private" value="private" value="<?php echo $_REQUEST['private'] ?>" disabled>
                    </fieldset>
                </fieldset>
                <fieldset>
                    <legend>Event Listing</legend>
                    <label for="description">Listing Description</label><br>
                    <textarea id="description"
                    placeholder="Give a description of the event for attendees."></textarea><br><br>
                    <label for="advertising">Advertise Your Event?</label><br>
                    <label for="ad1">In Restaraunt</label>
                    <input type="checkbox" name="ad1" id="ad1" value="<?php echo $_REQUEST['ad1'] ?>" disabled>
                    <label for="ad2">Website Homepage</label>
                    <input type="checkbox" name="ad2" id="ad2" value="<?php echo $_REQUEST['ad2'] ?>" disabled>
                    <label for="ad3">Events Calendar</label>
                    <input type="checkbox" name="ad3" id="ad3" value="<?php echo $_REQUEST['ad3'] ?>" disabled>
                </fieldset>
                <fieldset>
                    <legend>Additional Information</legend>

                    <label for="18plus">Is This Even Adults Only:</label><br>
                    <input type="text" name="18plus" id="18plus" value="<?php echo $_REQUEST['18plus'] ?>" disabled><br>

                    <label for="alcohol">Will Alcohol Be Served:</label><br>
                    <input type="text" name="alcohol" id="alcohol" value="<?php echo $_REQUEST['alcohol'] ?>" disabled><br>

                    <label for="add_info">Additional Information</label><br>
                    <textarea id="add_info" name="add_info" rows="4" disabled><?php echo $_REQUEST['add_info'] ?>"</textarea>

                </fieldset><br>
                <button type="submit" id="submit">Submit</button>
          </div>
        </main>
        <footer><p>Pizza Pros Inc. Coplyright 2015</p></footer>
    </body>
</html>

<!-- This entire script, including the opening and closing ?php tags, can be nested inside of any other tag, such as div or p, to control positioning and formatting of confirmation message spit out by the email script -->
<h2>
<?php
  if (isset($_REQUEST['email'])) { //if "email" variable is filled out, send email
  
  //Set admin email for email to be sent to (use you own MATC email address)
    $admin_email = "ogasa@gmatc.matc.edu"; 

  //Set PHP variable equal to information completed on the HTML form
    $email = $_REQUEST['email']; //Request email that user typed on HTML form
    $phone = $_REQUEST['phone']; //Request phone that user typed on HTML form
    // $reservation_date = $_REQUEST['reservation_date']; //Request subject that user typed on HTML form
    $subject = $_REQUEST['Event Name']; //Request subject that user typed on HTML form
    // $message = $_REQUEST['message']; //Request message that user typed on HTML form
  //Combine first name and last name, adding a space in between
    $name = $_REQUEST['first_name'] . " " .  $_REQUEST['last_name']; 
            
  //Start building the email body combining multiple values from HTML form    
    $body  = "From: " . $name . "\n"; 
    $body .= "Email: " . $email . "\n"; //Continue the email body
    $body .= "Phone: " . $phone . "\n"; //Continue the email body
    // $body .= "Reservation Date: " . $reservation_date . "\n"; //Continue the email body
    // $body .= "Message: " . $message; //Continue the email body
  
  //Create the email headers for the from and CC fields of the email     
    $headers = "From: " . $name . " <" . $email . "> \r\n"; //Create email "from"
    $headers .= "CC: " . $name . " <" . $email . ">"; //Send CC to visitor
    
  //Actually send the email from the web server using the PHP mail function
  mail($admin_email, $subject, $body, $headers); 
    
  //Display email confirmation response on the screen
  echo "Thank you for contacting us!"; 
  }
  
  //if "email" variable is not filled out, display an error
  else  { 
     echo "There has been an error!";
        }
?>

</h2>
</body>
</html>