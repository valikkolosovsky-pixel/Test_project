<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<section class="form-section">
  <h3>Let’s discuss your Project</h3>

  <div class="form-container">
    <form class="main-form">

      <label>Name*</label>
      <input type="text" id="name" name="name">

      <label>Email*</label>
      <input type="email" id="email" name="email">

      <label>Location</label>
      <input type="text" id="location" name="location">

      <div class="double-input">
        <div>
          <label>Budget*</label>
          <input type="text" id="budget" name="budget">
        </div>

        <div>
          <label>Subject*</label>
          <input type="text" id="subject" name="subject">
        </div>
      </div>

      <label>Message*</label>
      <textarea id="message" name="message"></textarea>

      <button type="submit" class="submit-btn">
        <span>Submit</span>
      </button>

    </form>
  </div>
</section>

<footer class="footer">
  <div class="footer__logo">
    <span>Бруклін</span>
  </div>

  <ul class="footer__menu">
    <li><a href="#">Дім</a></li>
    <li><a href="#">Про нас</a></li>
    <li><a href="#">Процес</a></li>
    <li><a href="#">Портфоліо</a></li>
    <li><a href="#">Блог</a></li>
    <li><a href="#">Послуги</a></li>
    <li><a href="#">Контакти</a></li>
  </ul>

  <p class="footer__copyright">
    &copy; 2022 Picto. Усі права захищено.
  </p>
</footer>

<script src="script.js"></script>

</body>
</html>