<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body>
  
  <!-- header section starts -->

  <header class="header">
    <div class="user">
      <img src="image/user.webp">
      <h3>Farzana Akter</h3>
      <p>web developer</p>
    </div>

    <nav class="navbar">
      <a href="#home">home</a>
      <a href="#about">about</a>
      <a href="#services">services</a>
      <a href="#portfolio">portfolio</a> 
      <a href="#contact">contact</a>
    </nav>
  </header>
  
  <!-- header section ends -->

  <div id="menu-btn" class="fas fa-bars"></div>

  <!-- theme toggler -->

  <div id="theme-toggler" class="fas fa-moon"></div>

  <!-- home section starts -->

  <section id="home" class="home">

    <div class="content">
      <h3 >Farzana Akter</h3>
      <p>I'm a web developer</p>
      <a href="#" class="btn">download CV</a>
    </div>

    <div class="share">
      <a href="#" class="fab fa-facebook-f"></a>
      <a href="#" class="fab fa-twitter"></a>
      <a href="#" class="fab fa-instagram"></a>
      <a href="#" class="fab fa-linkedin"></a>
    </div>

  </section>

  <!-- home section ends -->

  <!-- about section starts -->

  <section id="about" class="about">

    <h1 class="heading"><span> about </span> me </h1>
    <div class="row">
      <div class="box-container">

        <div class="box">
          <h3>1+</h3>
          <p>years of experience</p>
        </div>

        <div class="box">
          <h3>110+</h3>
          <p>satisfied clients</p>
        </div>
  
        <div class="box">
          <h3>10+</h3>
          <p>Project</p>
        </div>
          
        <div class="box">
          <h3>105+</h3>
          <p>working hours</p>
        </div>

      </div>

      <div class="content">
        <h3>my name is <span>farzana akter</span></h3>
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Totam sunt qui aspernatur libero eius accusantium maiores vitae quisquam enim a, expedita, sed, eum eos? Magnam ipsum totam quas voluptatem ea.</p>
        <a href="#" class="btn">contact me</a>
      </div>

    </div>

    <div class="row">
      

      <div class="progress1" id="progress1">
        <h3>web design <span>90%</span></h3>
        <div class="bar1 bar1-1-1"><span></span></div>
        <h3>web development <span>80%</span></h3>
        <div class="bar1 bar1-1-2"><span></span></div>
        <h3>graphic design <span>75%</span></h3>
        <div class="bar1 bar1-1-3"><span></span></div>
        <h3>UI/UX design <span>60%</span></h3>
        <div class="bar1 bar1-1-4"><span></span></div>
      </div>
      
      <div class="progress1" id="progress2">
        <h3>HTML <span>95%</span></h3>
        <div class="bar1 bar1-2-1"><span></span></div>
        <h3>CSS <span>80%</span></h3>
        <div class="bar1 bar1-2-2"><span></span></div>
        <h3>JavaScript <span>75%</span></h3>
        <div class="bar1 bar1-2-3"><span></span></div>
        <h3>PHP <span>90%</span></h3>
        <div class="bar1 bar1-2-4"><span></span></div>
      </div>

    </div>

  </section>

  <!-- about section ends -->

  <!-- services section starts -->

  <section id="services" class="services">

    <h1 class="heading"> my <span>services</span></h1>
    
    <div class="box-container">

      <div class="box">
        <i class="fas fa-code"></i>
        <h3>web design</h3>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sit minima maiores, delectus magnam voluptates blanditiis. At molestiae quod error corporis.</p>
      </div>

      <div class="box">
        <i class="fas fa-paint-brush"></i>
        <h3>graphic design</h3>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sit minima maiores, delectus magnam voluptates blanditiis. At molestiae quod error corporis.</p>
      </div>

      <div class="box">
        <i class="fas fa-mobile"></i>
        <h3>responsive design</h3>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sit minima maiores, delectus magnam voluptates blanditiis. At molestiae quod error corporis.</p>
      </div>

      <div class="box">
        <i class="fas fa-bullhorn"></i>
        <h3>digital marketing</h3>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sit minima maiores, delectus magnam voluptates blanditiis. At molestiae quod error corporis.</p>
      </div>

      <div class="box">
        <i class="fas fa-search-dollar"></i>
        <h3>SEO marketing</h3>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sit minima maiores, delectus magnam voluptates blanditiis. At molestiae quod error corporis.</p>
      </div>

      <div class="box">
        <i class="fab fa-wordpress"></i>
        <h3>wordpress</h3>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sit minima maiores, delectus magnam voluptates blanditiis. At molestiae quod error corporis.</p>
      </div>

    </div>
  </section>

  <!-- services section ends -->

  <!-- portfolio section starts -->

  <section id="portfolio" class="portfolio">

    <h1 class="heading"> my <span>portfolio</span></h1>

    <div class="box-container">

      <?php
        $conn = new PDO(
          "mysql:host=localhost;dbname=portfolio_db",
          "root",
          ""
        );

        $stmt = $conn->query("SELECT * FROM portfolio ORDER BY id DESC");
        ?>

        <div class="box-container">

          <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)){ ?>
            <div class="box">
              <img src="uploads/portfolio/<?= $row['image'] ?>">
              <div class="content">
                <h3><?= htmlspecialchars($row['title']) ?></h3>
              </div>
            </div>
          <?php } ?>

        </div>
    </div>

  </section>

  <!-- portfolio section ends -->

  <!-- contact section  starts -->

  <section id="contact" class="contact">

    <h1 class="heading"> <span>contact</span> me </h1>

    <form id="contactForm">
      <input type="text" name="name" placeholder="Enter your name" class="box" autocomplete="off" required>
      <input type="email" name="email" placeholder="Enter your email" class="box" autocomplete="off" required>
      <input type="text" name="subject" placeholder="Enter your subject" class="box" autocomplete="off">
      <textarea name="message" placeholder="Enter your message" class="box"></textarea>
      <button class="btn">Send</button>
    </form>


  </section>

  <!-- contact section ends -->

  <div class="credits"> created by <span>web designer</span></div>

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <!-- custom js file link -->
  <script src="script.js"></script>
</body>
</html>