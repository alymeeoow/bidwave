<?php
session_start();

include '../../../php/dbConnection.php';


if (!isset($_SESSION["admin_id"]) || $_SESSION["admin_id"] != 1) {

    header("Location: AdminLogin.php");
    exit;
}

function sendMessage($admin_id, $receiver_id, $message)
{
    global $conn;

    $sql = "INSERT INTO bidwave_chats (admin_id, user_id, receiver_id, message, timestamp) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $admin_id, $receiver_id, $admin_id, $message);

    if ($stmt->execute()) {
    } else {

        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

function getChatMessages($admin_id, $receiver_id)
{
    global $conn;
    $sql = "SELECT c.*, u.email FROM bidwave_chats c JOIN bidwave_users u ON c.user_id = u.user_id WHERE (c.admin_id = ? AND c.user_id = ? AND c.receiver_id IS NULL) OR (c.admin_id = ? AND c.user_id = ? AND c.receiver_id IS NOT NULL) ORDER BY c.timestamp";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiii", $admin_id, $receiver_id, $admin_id, $receiver_id);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $messages = array();
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }

        return $messages;
    } else {
        echo "Error: " . $stmt->error;
        return array();
    }
}


function getAllUsers()
{
    global $conn;
    $sql = "SELECT * FROM bidwave_users";
    $result = $conn->query($sql);
    $users = array();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    } else {

        echo "Error: " . $conn->error;
    }
    return $users;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["message"]) && !empty($_POST["receiver_id"])) {
        $admin_id = $_SESSION["admin_id"];
        $receiver_id = $_POST["receiver_id"];
        sendMessage($admin_id, $receiver_id, $_POST["message"]);
    }
}


$users = getAllUsers();


$receiver_id = isset($_GET["receiver_id"]) ? $_GET["receiver_id"] : null;


$admin_messages = ($receiver_id) ? getChatMessages($_SESSION["admin_id"], $receiver_id) : array();






$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Chat</title>
    <link rel="stylesheet" href="../../../static/style/UserChat.css">
    <style>
        .conacc {
            display: flex;
            flex-direction: column;
        }

        .conper {
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }

        .conper a {
            text-decoration: none;
            color: black;
            font-weight: bold;
        }

        .conper:hover {
            background-color: #f5f5f5;
        }

        .conmessage-admin {
            display: flex;


            margin-bottom: 10px;
        }

        .conmessage-user {
            display: block;
            display: flex;
            justify-content: flex-end;
            margin-bottom: 10px;
        }

        .text-admin,
        .text-user {

            padding: 10px;
            border-radius: 10px;
            max-width: 70%;
        }

        .text-admin p,
        .text-user p {

            word-wrap: break-word;

        }
    </style>
</head>

<body>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

        <div class="whole">

            <div class="acc">
                <div class="name">

                <i style="margin-left: 20px;" class="fas fa-arrow-left" onclick="redirect()"></i>

                    <h1>Chat with Users</h1>
                 
                </div>
                <div class="accounts">
                    <div class="conacc">
                        <?php foreach ($users as $user) : ?>
                            <div class="conper">
                                <a href="?receiver_id=<?php echo $user['user_id']; ?>"><?php echo $user['email']; ?></a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="chats">



                <div class="conchat">

                    <?php if ($receiver_id) : ?>
                        <?php
                        // Fetch the email of the user
                        $user_email = '';
                        foreach ($users as $user) {
                            if ($user['user_id'] == $receiver_id) {
                                $user_email = $user['email'];
                                break;
                            }
                        }
                        ?>
                        <div class="user-email">
                            <p style="margin-left: 40%; font-weight:bold;"> <?php echo $user_email; ?></p>
                        </div>
                    <?php endif; ?>



                    <?php foreach ($admin_messages as $message) : ?>

                        <?php if ($message['receiver_id'] == $_SESSION["admin_id"]) : ?>
                            <div class="conmessage-user">
                                <div class="text-user">
                                    <p style="color:black;"><?php echo $message['message']; ?></p>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class="conmessage-admin">
                                <div class="text-admin">
                                    <p><?php echo $message['message']; ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="coninput">
                    <div class="inp">
                        <textarea id="myTextarea" name="message" rows="2" cols="50" oninput="autoResize(this)" spellcheck="false"></textarea>
                        <input type="hidden" name="receiver_id" value="<?php echo $receiver_id; ?>">
                        <button type="submit"><i class="fas fa-paper-plane"></i> SEND</button>
                    </div>
                </div>
            </div>
    </form>
    <script>
        function autoResize(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        }


        function redirect(){


            window.location.href ='admin.php'
        }

    
    </script>
</body>

</html>