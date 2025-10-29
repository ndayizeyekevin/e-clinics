<?php 
session_start();
error_reporting(0);

// Make sure only an admin is allowed
if (!isset($_SESSION['damsid']) || $_SESSION['role'] != 'admin') {
  header('location: /dams/logout.php');
  exit;
} else {
	require_once '../../includes/dbconnection.php';
	$connection = $dbh;
  $role = ucwords($_SESSION['role']);
  $title = 'Create User';
	try {
	// Fetch doctor specializations from the database

	$stmt_specialization = $connection->prepare("SELECT ID, Specialization FROM tblspecialization ORDER BY Specialization");
	$stmt_specialization->execute();
	$specialization = $stmt_specialization->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $e) {
	// Log the error and display a generic message
	error_log("Database Error: " . $e->getMessage());
	echo "An error occurred while fetching data. Please try again later.";
	exit();
	}
  // Include the header (which opens the <html> and <body> tags)
  include '../partials/header.php';

  // Include the sidebar
  include '../partials/sidebar.php';
  ?>

    <!-- MAIN WRAPPER (Header, Content, Footer) -->
    <div id="main-wrapper">
      
      <!-- MAIN CONTENT -->
      <div id="main-content" class="mb-5 mt-5">
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Harum, consequuntur quis provident molestiae aut ad quia amet officiis saepe deserunt sint minima vero voluptate error, ullam placeat libero odit vitae dolores id debitis? Odio dicta quisquam praesentium quasi excepturi, ducimus nulla officia illo deleniti earum necessitatibus, delectus, animi reiciendis dolorem cumque. Rem vero ullam itaque quas delectus enim doloribus impedit, odio magnam velit quam, reprehenderit dolores necessitatibus fugiat voluptates explicabo, eum maxime ratione! Asperiores eligendi officiis pariatur qui, eveniet magnam iusto aut. Consequatur, praesentium. Eius accusantium, odit ipsum officia ut nulla? Iste eaque est ipsum consectetur, modi sit ipsam provident nesciunt reprehenderit repellendus molestias ratione, voluptates porro dolorem! Consectetur eveniet, quo, rem alias magni recusandae explicabo non, totam ipsum fugit vero inventore! Hic dolorum aliquid nostrum nesciunt aspernatur dolor dolorem minima exercitationem expedita at! Eius, totam enim. Unde excepturi consequuntur velit impedit beatae aspernatur sapiente sequi totam vitae debitis quos voluptates obcaecati sit dolorem sunt dignissimos expedita odio, esse eius numquam eos magnam amet doloribus? Sequi autem error voluptas architecto corporis aut exercitationem, illo magnam deserunt odit dolores molestias id fuga iste ea hic quidem ab. Dolorem dolorum adipisci incidunt quod eaque corporis, doloremque libero itaque, ipsa molestiae at odio?</p>
      </div>
        
        <!-- Footer -->
        <?php 
          include '../partials/footer.php'; 
        ?>
    
<?php
}
?>