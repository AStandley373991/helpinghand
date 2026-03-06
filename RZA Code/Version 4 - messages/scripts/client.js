function checkusername(el) {
    // This function will check if the username entered to register is not in the database
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) { // This will wait until the server has accepted the requests and responded
            var response = JSON.parse(this.responseText); // This will parse the response from a JSON into JavaScript values to be used
            if (response == "0") {
                // If response is zero changes the input value from invalid to valid
                el.classList.replace("invalid", "valid")
                el.setCustomValidity("")
            } else {
                // If response is anything else it will changes the input value from valid to invalid
                el.classList.replace("valid", "invalid")
                el.setCustomValidity("This username already exists")
                el.reportValidity()
            }
        }
    };
    xhttp.open("POST", "scripts/check_username.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
    var username = "username=" + el.value //Gets the username which was input by the user
    xhttp.send(username)
}

function validate_password() {
    // This function checks if the password matches to make sure the user enters the right password that they want
    var password = document.getElementById("password");
    var confirm_password = document.getElementById("confirmPassword");

    // Will stop the function if there is nothing in the confirm password input
    if (confirm_password.value == "") {
        return
    }

    let isValid = true;


    if (password.value != confirm_password.value) {
        // if the passwords dont match it will return false and send a message to the user
        confirm_password.classList.replace("valid", "invalid")
        confirm_password.setCustomValidity("The password did not match")
        confirm_password.reportValidity()
        isValid = false
        confirm_password.value = "" // Resets the value in confirm password

    } else {
        confirm_password.classList.replace("invalid", "valid")
        isValid = true
    }

    return isValid
}

function authenticated() {
    // This recieves the response from the authenticated PHP to see if a user is logged in
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var response = JSON.parse(this.responseText);
            handle_login(response) // Another function used to handle the nav bar text and script change
            display_message(response.message, response.type) // Used to display to the user that they are not logged in
        }
    };
    xhttp.open("GET", "scripts/authenticated.php", true);
    xhttp.send();
}

function auth() {
    // This recieves the response from the authenticated PHP to see if a user is logged in
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var response = JSON.parse(this.responseText);
            handle_login(response) // Another function used to handle the nav bar text and script change
            display_message(response.message, response.type) // Used to display to the user that they are not logged in
        }
    };
    xhttp.open("POST", "scripts/login.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
    var data = "username=" + document.getElementById("username").value + "&password=" + document.getElementById("password").value;
    xhttp.send(data);
    return false; // Prevents the form from submitting and refreshing the page
}

function handle_login(response) {

    // This will change the text and function of the login link as to whether the user is logged in or not
    if (response.authenticated == false) {
        document.getElementById("login_link").innerText = "Login"
        document.getElementById("login_link").setAttribute("href", "login.html")

    } else {
        document.getElementById("login_link").innerText = "Logout"
        document.getElementById("login_link").setAttribute("href", "scripts/logout.php")

    }
    if (response.redirect) {
        window.location.href = response.redirect;
    }

}

function display_message(messages, type) {
    const cookieName = `${type}`;
    if (getCookie(cookieName) === "1") return;

    // Clones the template in the HTML page to allow for multiple messages
    message = document.getElementById("template").cloneNode(true);
    message.setAttribute("id", ""); // Removes id to allow the messages to be visible

    message_text = message.getElementsByTagName("h3")[0];
    message_text.innerText = messages;

    // Adds checkbox label for cookie preference
    cookie_check_text = message.getElementsByTagName("h4")[0];
    cookie_check_text.innerText = "Do not show " + type + " messages";

    document.getElementById("messages").appendChild(message)
}

function remove(el) {
    // Function to remove the message
    el.parentNode.parentNode.removeChild(el.parentNode)
}

function remember_choice() {
    // Toggle the "authentication" cookie between 0 and 1
    if (getCookie("authentication") == 1) {
        setCookie("authentication", 0)
    } else {
        setCookie("authentication", 1)
    }
}

function setCookie(cname, cvalue, exdays) {
    // This function is used to set different values for different cookies
    const d = new Date();
    d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
    let expires = "expires=" + d.toUTCString();

    // Encode the value and write the cookie
    document.cookie = cname + "=" + encodeURIComponent(cvalue) + "; " + expires + "; path=/";
}

function getCookie(cname) {
    // This function is used to find the cookie using its name
    let name = cname + "=";
    let ca = document.cookie.split(';')

    // Loop through cookies
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i];

        // Trim leading spaces
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }

        // If cookie name matches, return its value
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}