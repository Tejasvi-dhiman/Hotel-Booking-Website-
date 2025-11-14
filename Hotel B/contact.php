<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TD Hotel-Contact</title>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
    <?php require('include/links.php');?>
    
  </head>
  <body class="bg-light">
    <?php require('include/header.php');?>
    <div class="my-5 px-4">
      <h2 class="fw-bold h-font text-center">CONTACT US</h2>

      <div class="h-line"></div>
      <p class="text-center mt-3">
        Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quia alias
        dolor repudiandae quae <br />
        saepe tempora iste dolores nemo odio ducimus delectus porro quas
        recusandae vitae non, distinctio laudantium magni velit.
      </p>
    </div>

    <div class="container">
      <div class="row">
        <div class="col-lg-6 col-md-6 mb-5 px-4">
          <div
            class="bg-white rounded shadow p-4 "
          >
          <iframe  class="w-100 rounded "
            height="320" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d55304.79599295493!2d77.51522754361177!3d29.963627040582686!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390eea921f841f45%3A0x39baf780903811f!2sSaharanpur%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1737818534525!5m2!1sen!2sin"   loading="lazy" ></iframe>
          <h5> Address</h5>
          <a href="https://maps.app.goo.gl/6hkoXcT46KH6hk7fA" target="_blank" class="d-inline-block text-decoration-none text-dark mb-2"> <i class="bi bi-geo-alt"></i>XYZ, Saharanpur  ,Uttar Pardesh</a>
          
          <h5 class="mt-4">Call Us</h5>
            <a
              href="tel: +912536478695"
              class="d-inline-block mb-2 text-decoration-none text-dark"
            >
              <i class="bi bi-telephone-fill"></i> +912536478695</a
            >
            <br />
            <a
              href="tel: +912536478695"
              class="d-inline-block text-decoration-none text-dark"
            >
              <i class="bi bi-telephone-fill"></i> +912536478695</a
            >
            <h5 > E-mail</h5>
            <a href="mailto:Teju@gmail.com" class="d-inline-block text-decoration-none text-dark"> <i class="bi bi-envelope-fill "></i>  Teju@gmail.com</a>
           
            <h5 class="mt-4">Follow Us</h5>
            <a href="#" class="d-inline-block  text-dark fs-5 me-2">
            <i class="bi bi-twitter me-1"></i></a>
            
            
            <a href="#" class="d-inline-block  text-dark fs-5 me-2"><i class="bi bi-facebook me-1"></i> </a>
             
           
            <a href="#" class="d-inline-block  text-dark fs-5 "><i class="bi bi-instagram me-1"></i></a>
             
            
          
          </div>
        </div>
        <div class="col-lg-6 col-md-6  px-4">
          <div
            class="bg-white rounded shadow p-4 "
          >
          <form action="">
            <h5>Send a message </h5>
            <div class="mt-3">
            <label class="form-label fw-500">Name</label>
            <input type="text" class="form-control shadow-none" />
          </div>
          <div class="mt-3">
            <label class="form-label fw-500">E-mail</label>
            <input type="email" class="form-control shadow-none" />
          </div>
          <div class="mt-3">
            <label class="form-label fw-500">Subject</label>
            <input type="text" class="form-control shadow-none" />
          </div>
          <div class="mt-3">
            <label class="form-label fw-500">Message</label>
            <textarea class="form-control shadow-none"  rows="5" style=" resize:none;" ></textarea>
          </div> 
          <button type="submit" class="btn text-white custom-bg mt-3 ">
              SEND
            </button>
          </form>
           
          </div>
        </div>
        
      </div>
    </div>

    <?php require('include/footer.php');?>
  </body>
</html>
