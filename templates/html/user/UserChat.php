<?php
session_start();

include_once '../../../php/dbConnection.php';

function sendMessage($user_id, $message)
{
    global $conn;

    $sql = "INSERT INTO bidwave_chats (user_id, admin_id, receiver_id, message, timestamp) VALUES (?, 1, NULL, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $message);

    if ($stmt->execute()) {
        // Message sent successfully
    } else {
        // Error handling if message sending fails
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

function getUserMessages($user_id)
{
    global $conn;
    $sql = "SELECT admin_id, message FROM bidwave_chats WHERE user_id = ? AND admin_id = 1"; // Filter messages only from the admin
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = array();
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row; // Store both admin_id and message
    }

    // Debugging: Output fetched messages
  
    return $messages;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["message"])) {
        if (isset($_SESSION["user_id"])) {
            sendMessage($_SESSION["user_id"], $_POST["message"]);
        } else {
            echo "User ID not found. Please log in.";
        }
    }
}

$user_id = isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : null;
$user_messages = getUserMessages($user_id);
$conn->close();
?>





<!DOCTYPE html>
<html lang="en">

<style>
        /* CSS styles for message containers */
        .conmessage-admin {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 10px;
        }

        .conmessage-user {
            display: block;
            display: flex;
            justify-content: flex-start;
            margin-bottom: 10px;
        }

        .text-admin,
        .text-user {
            padding: 10px;
            border-radius: 10px;
            max-width: 70%;
        }

        .text-admin p {
            margin: 0;
            background-color: gray;
            color: white;
        }

        .text-user p {
            margin: 0;
            background-color: blue;
            color: white;
        }
    </style>



       
     
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../../static/style/UserChat.css">
</head>

<body>
<style>
       
    </style>

  
    </style>
    <div class="whole">
        <div class="acc">
            <div class="name">
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?> ">
                    <i class="fas fa-arrow-left" onclick="redirect('landing.php')"></i>
                    <h1>Chat with Admin</h1>
            </div>
            <div class="accounts">
                <div class="conacc">
                    <div class="conper">
                        <div class="pic">
                            <img src="E.png" alt="">
                        </div>
                        <div class="accname">
                            <p>ADMIN</p>
                        </div>
                        <div class="blur"></div>
                    </div>
                    <div class="conper">
                        <div class="pic">
                            <img src="E.png" alt="">
                        </div>
                        <div class="accname">
                            <p></p>
                        </div>
                        <div class="blur"></div>
                    </div>
                    <div class="conper">

                    </div>
                    <div class="conper">

                    </div>
                    <div class="conper">

                    </div>
                    <div class="conper">

                    </div>
                    <div class="conper">

                    </div>
                    <div class="conper">

                    </div>
                    <div class="conper">

                    </div>
                    <div class="conper">

                    </div>
                </div>
            </div>
        </div>
        <div class="conchat" id="messageContainer">
    <?php $count = 0; ?>
    <?php foreach ($user_messages as $index => $message) : ?>
        <?php $count++; ?>
        <?php if ($message['admin_id'] == 1) : ?>
            <div class="conmessage-admin">
                <div class="pic-admin"></div>
                <div class="text-admin" style="color: <?php echo $count % 2 == 0 ? '#555' : '#3498db'; ?>">
                    <p><?php echo $message['message']; ?></p>
                </div>
            </div>
        <?php else : ?>
            <div class="conmessage-user">
                <div class="pic-user"></div>
                <div class="text-user" style="color: <?php echo $count % 2 == 0 ? '#3498db' : '#555'; ?>">
                    <p><?php echo $message['message']; ?></p>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
</div>

        <div class="coninput " style="margin-top: -50px;">
            <div class="inp">


                <input type="hidden" name="admin_id" value="1"> >
                <textarea style="margin-left:-50px;" id="myTextarea" name="message" rows="2" cols="50" oninput="autoResize(this)" spellcheck="false"></textarea>


                <button type="submit"><i class="fas fa-paper-plane"> SEND</i></button>
                </form>
            </div>
        </div>
    </div>
    </div>
    <script>
        function redirect(page) {
            window.location.href = page;
        }

        function autoResize(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        }

      
       
      
    document.addEventListener("DOMContentLoaded", function () {
        var messageContainers = document.querySelectorAll(".conmessage-user, .conmessage-admin");
        var messageCounter = 0;
        messageContainers.forEach(function (container) {
            var textElement = container.querySelector("p");
            if (messageCounter % 2 === 0) {
                container.style.justifyContent = "flex-end"; 
                textElement.style.color = " black"; 
            } else {
                container.style.justifyContent = "flex-start"; 
                textElement.style.color = "white"; 
            }
            messageCounter++;
        });
    });




    </script>
</body>

</html>