<?php
include('doctor/includes/dbconnection.php');
if (!empty($_POST["sp_id"])) {
    $spid=$_POST["sp_id"];
    $sql=$dbh->prepare("SELECT * FROM tbldoctor WHERE SpecializationID = :spid AND Status = :status ORDER BY FullName ASC");
    $sql->execute([
        ':spid' => $spid,
        ':status' => 'active'
    ]);	
?>
    <option value="">Select Doctor</option>
    <?php
    while ($row =$sql->fetch()) {
    ?>
    <option value="<?php echo $row["ID"]; ?>"><?php echo $row["Title"] . " " . $row["FullName"]; ?></option>
    <?php
    }
}
?>