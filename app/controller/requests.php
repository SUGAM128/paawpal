<?php
require(ROOT . "/app/model/Pet.php");
require(ROOT . "/app/model/User.php");
require(ROOT . "/app/model/Mailer.php");

$Pet = new Pet();
$User = new User();
$Mailer = new Mailer();

// ================== APPROVE & REJECT LOGIC ==================
if (isset($_GET['adoptionId']) && isset($_GET['action']) && isset($_GET['petId'])) {

    $adoptionId = $_GET['adoptionId'];
    $petId = $_GET['petId'];
    $action = $_GET['action'];
    $ownerEmail = $_SESSION['user']['email'];

    // Get Adoption Data
    $adoptionData = $Pet->get_data_by_constraint('adoption', 'id', $adoptionId, true);
    if (!$adoptionData) {
        header("Location: /furreverfriends/requests?success=false");
        exit();
    }

    // Get Adopter Data
    $adopterData = $Pet->get_data_by_constraint('user', 'email', $adoptionData[0]['adopter_id'], true);
    if (!$adopterData) {
        header("Location: /furreverfriends/requests?success=false");
        exit();
    }

    // Get Pet Data
    $petData = $Pet->get_data_by_constraint('listed_pet', 'id', $adoptionData[0]['pet_id'], true);
    if (!$petData) {
        header("Location: /furreverfriends/requests?success=false");
        exit();
    }

    $adopterEmail = $adopterData[0]['email'];
    $adopterName = $adopterData[0]['name'];
    $petName = $petData[0]['name'];
    $petGender = $petData[0]['gender'];
    $petAge = $petData[0]['age'];

    if ($action === 'Approve') {
        $result = $Pet->approve_adoption($adoptionId, $petId, $ownerEmail);
        if ($result == 1) {

            // Email to Adopter
            $adopterSubject = "Adoption Request Approved";
            $adopterMessage = "Your adoption request for the following pet has been approved. <br><br>
                <strong>Pet Details:</strong><br>
                Name: $petName <br>
                Gender: $petGender <br>
                Age: $petAge <br>
                Previous Owner Email: $ownerEmail <br><br>
                Thank you for using our website.";

            $Mailer->smtp_mailer($adopterEmail, $adopterSubject, $adopterMessage);

            // Email to Owner
            $ownerSubject = "Your Pet is Adopted";
            $ownerMessage = "Congratulations! Your pet $petName has been adopted by $adopterName.";
            $Mailer->smtp_mailer($ownerEmail, $ownerSubject, $ownerMessage);

            header("Location: /furreverfriends/requests?success=true");
            exit();
        }

    } elseif ($action === 'Reject') {
        $result = $Pet->reject_adoption($adoptionId, $petId, $ownerEmail);
        if ($result == 1) {

            // Email to Adopter
            $adopterSubject = "Adoption Request Rejected";
            $adopterMessage = "We regret to inform you that your adoption request for $petName has been rejected.";
            $Mailer->smtp_mailer($adopterEmail, $adopterSubject, $adopterMessage);

            header("Location: /furreverfriends/requests?success=true");
            exit();
        }
    }

    // If neither approve nor reject worked
    header("Location: /furreverfriends/requests?success=false");
    exit();
}

// ================== GET PENDING REQUESTS ==================
$requestData = $Pet->get_pending_requests($_SESSION['user']['email']);

if ($requestData != null) {
    foreach ($requestData as $key => $req) {
        $petInfo = $Pet->get_data_by_constraint('listed_pet', 'id', $req['pet_id'], true);
        if ($petInfo) {
            $requestData[$key]['pet_name'] = $petInfo[0]['name'];
            $requestData[$key]['photo_path'] = $petInfo[0]['photo_path'];
        }
    }
} else {
    $requestData = [];
}

require(ROOT . 'app/controller/base.php');
?>
