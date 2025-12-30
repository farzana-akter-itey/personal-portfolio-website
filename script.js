let menu = document.querySelector('#menu-btn');
let header = document.querySelector('.header');
let navLinks = document.querySelectorAll('.navbar a');

menu.onclick =  () =>{
    menu.classList.toggle('fa-times');
    header.classList.toggle('active');
};

/* close menu when clicking a link */
navLinks.forEach(link => {
  link.onclick = () => {
    menu.classList.remove('fa-times');
    header.classList.remove('active');
  };
});

let themeToggler = document.querySelector('#theme-toggler');

/* load saved theme */
if (localStorage.getItem('theme') === 'dark') {
  document.body.classList.add('active');
  themeToggler.classList.add('fa-sun');
  themeToggler.classList.remove('fa-moon');
}

themeToggler.onclick = () => {
  document.body.classList.toggle('active');
  themeToggler.classList.toggle('fa-sun');
  themeToggler.classList.toggle('fa-moon');

  /* save theme */
  if (document.body.classList.contains('active')) {
    localStorage.setItem('theme', 'dark');
  } else {
    localStorage.setItem('theme', 'light');
  }
};

$('#contactForm').on('submit', function(e){
  e.preventDefault();

  $.ajax({
    url: 'contact.php',
    method: 'POST',
    data: $(this).serialize(),
    success: function(res){
      if(res.trim() === 'success'){
        $('#msg').css('color','green').text('Message sent successfully!');
        $('#contactForm')[0].reset();
      } else {
        $('#msg').css('color','red').text('Please fill all required fields!');
      }
    }
  });
});
