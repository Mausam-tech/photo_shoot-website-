<main>
  <div id="demo" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    <ul class="carousel-indicators">
      <li data-target="#demo" data-slide-to="0" class="active"></li>
      <li data-target="#demo" data-slide-to="1"></li>
      <li data-target="#demo" data-slide-to="2"></li>
    </ul>

    <!-- The slideshow -->
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="./car_image/one.jpg" alt="Image one" width="1100" height="500">
        <!-- Typing effect text for the first slide -->
        <div class="carousel-caption typing-effect">
          <p><span id="typed-text"></span><span id="cursor">|</span></p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="./car_image/two.jpg" alt="Chicago" width="1100" height="500">
        <!-- Typing effect text for the second slide -->
        <div class="carousel-caption typing-effect">
          <p><span id="typed-text"></span><span id="cursor">|</span></p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="./car_image/three.jpg" alt="Image error" width="1100" height="500">
        <!-- Typing effect text for the third slide -->
        <div class="carousel-caption typing-effect">
          <p><span id="typed-text"></span><span id="cursor">|</span></p>
        </div>
      </div>
    </div>

    <!-- Left and right controls -->
    <a class="carousel-control-prev" href="#demo" data-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </a>
    <a class="carousel-control-next" href="#demo" data-slide="next">
      <span class="carousel-control-next-icon"></span>
    </a>
  </div>

  <!-- Flex container to hold the divs for Portfolio, Gallery, Experience, and Contact -->
  <div class="flex-container mt-5">
    <!-- Portfolio Section -->
    <div class="flex-box" style="background-image: url('./car_image/portfolio.jpg');">
      <div class="overlay">
        <h2>Portfolio</h2>
        <p>Explore our collection of past and current projects.</p>
        <a href="index.php?click=portfolio" class="btn btn-primary">Visit Portfolio</a>
      </div>
    </div>

    <!-- Gallery Section -->
    <div class="flex-box" style="background-image: url('./car_image/gallery.jpg');">
      <div class="overlay">
        <h2>Gallery</h2>
        <p>Immerse yourself in high-resolution images.</p>
        <a href="index.php?click=gallery" class="btn btn-primary">Visit Gallery</a>
      </div>
    </div>

    <!-- Experience and Skills Section -->
    <div class="flex-box" style="background-image: url('./car_image/experie.jpg');">
      <div class="overlay">
        <h2>Experience & Skills</h2>
        <p>Discover our expertise and accomplishments.</p>
        <a href="index.php?click=experience_skills" class="btn btn-primary">View Experience</a>
      </div>
    </div>

    <!-- Contact Section -->
    <div class="flex-box" style="background-image: url('./car_image/contact.jpg');">
      <div class="overlay">
        <h2>Contact</h2>
        <p>Get in touch for bookings or inquiries.</p>
        <a href="index.php?click=contact" class="btn btn-primary">Contact Us</a>
      </div>
    </div>
  </div>

</main>

<!-- Add this CSS for styling and typing effect -->
<style>
  /* Flex container for the sections */
  .flex-container {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 20px;
  }

  /* Individual flex-box styling */
  .flex-box {
    height: 300px;
    width: 400px;
    background-size: cover;
    background-position: center;
    position: relative;
    border-radius: 10px;
    transition: transform 0.3s ease-in-out;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  /* Overlay styling to add dark effect and text */
  .overlay {
    background: rgba(0, 0, 0, 0.5);
    color: white;
    padding: 20px;
    text-align: center;
    border-radius: 10px;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  /* Hover effect to scale up the boxes */
  .flex-box:hover {
    transform: scale(1.05);
  }

  /* Button styling */
  .btn {
    margin-top: 10px;
    text-transform: uppercase;
    font-weight: bold;
  }

  /* Typing effect text */
  .typing-effect {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
  }

  .typing-effect p {
    font-size: 50px;  /* Adjusted for larger text */
    font-style: italic;
    font-weight: bold;
    color: white;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
    margin: 0;
  }

  /* Blinking cursor */
  #cursor {
    font-weight: bold;
    color: white;
    animation: blink 0.7s infinite;
  }

  /* Blink animation for cursor */
  @keyframes blink {
    0% { opacity: 1; }
    50% { opacity: 0; }
    100% { opacity: 1; }
  }
</style>

<!-- Add this JavaScript for typing effect -->
<script>
  const texts = [
    "Welcome to Cherished Shots.",
    "We capture your most cherished moments.",
    "Let us tell your story with pictures."
  ];

  let textIndex = 0;
  let charIndex = 0;
  const typedTextElement = document.getElementById('typed-text');
  const cursorElement = document.getElementById('cursor');

  function type() {
    if (charIndex < texts[textIndex].length) {
      typedTextElement.textContent += texts[textIndex].charAt(charIndex);
      charIndex++;
      setTimeout(type, 100);
    } else {
      setTimeout(erase, 2000); // Wait before erasing
    }
  }

  function erase() {
    if (charIndex > 0) {
      typedTextElement.textContent = texts[textIndex].substring(0, charIndex - 1);
      charIndex--;
      setTimeout(erase, 50);
    } else {
      textIndex = (textIndex + 1) % texts.length; // Move to the next text
      setTimeout(type, 500);
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(type, 1000); // Start typing after 1 second
  });
</script>
