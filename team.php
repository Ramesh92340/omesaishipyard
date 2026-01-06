<?php
include 'db.connection/db_connection.php'; 
include 'header.php';
include 'navbar.php';
?>

<style>
  /* Team specific styles matching your gallery theme */
  .team-container {
    width: 100%;
  }

  .team-item {
    margin-bottom: 30px;
  }

  .team-card {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    background: #f8f9fa;
    height: 350px; /* Fixed height for team photos */
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
  }

  .team-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }

  .team-card:hover {
    transform: translateY(-10px);
  }

  .team-card:hover img {
    transform: scale(1.05);
  }

  /* Decorative border at bottom of card */
  .team-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: #e78200; /* Matching your sidebar color */
  }
</style>

<main id="main">

  <section class="services-header-section py-5">
    <div class="container" data-aos="fade-up">
      <div class="row align-items-center justify-content-center">
        <div class="col-md-2 col-lg-4 d-none d-md-block text-md-end pe-md-5">
          <div class="services-icon-box">
            <img src="assets/img/marine/serices_kit.png" alt="Icon" class="img-fluid" style="width: 100px;">
          </div>
        </div>

        <div class="col-md-6 col-lg-8">
          <h2 class="services-main-title">Our Professional Team</h2>
          <p class="services-main-desc"> 
            Meet the dedicated professionals at Ome Sai Marine. Our team of skilled engineers, technicians, and maritime experts works tirelessly to ensure the highest standards in shipbuilding, repairs, and marine infrastructure.
          </p>
          <div class="mt-4">
            <a href="https://wa.me/9444021209?text=I'm%20interested%20in%20your%20marine%20services" target="_blank" class="about-btn">Get In Touch</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="team-section pb-5">
    <div class="container">
      <div class="row team-container">
        <?php
        // Fetching team images from your team_table
        $team_query = "SELECT * FROM team_table ORDER BY id DESC";
        $team_result = $conn->query($team_query);

        if ($team_result->num_rows > 0) {
            while ($row = $team_result->fetch_assoc()) {
                // Correct path based on your admin upload location
                $file_path = "admin/uploads/gallery/team/" . $row['image_path'];
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6 team-item">
                    <div class="team-card">
                        <a href="<?php echo $file_path; ?>" class="glightbox">
                            <img src="<?php echo $file_path; ?>" alt="Ome Sai Marine Team">
                        </a>
                    </div>
                </div>
                <?php 
            } 
        } else {
            echo '<div class="col-12 text-center py-5"><h3>Our team gallery is being updated. Please check back soon!</h3></div>';
        }
        ?>
      </div>
    </div>
  </section>
</main>

<script>
  $(document).ready(function() {
    const lightbox = GLightbox({
      selector: '.glightbox'
    });
  });
</script>

<?php include 'footer.php'; ?>