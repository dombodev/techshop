<footer>
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="inner-content">
              <p>Copyright &copy; <?php echo date('Y'); ?>
                <a rel="nofollow noopener" href="https://www.demoproject.com" target="_blank">The Cool Clothing Co, LTD
                </a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <!-- Bootstrap core JavaScript -->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
    integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>

    <!-- Additional Scripts -->
    <!-- <script src="public/js/custom.js"></script> -->
    <!-- <script src="public/js/owl.js"></script>
    <script src="public/js/slick.js"></script>
    <script src="public/js/isotope.js"></script>
    <script src="public/js/accordions.js"></script> -->


    <script language="text/javascript">
      let cleared = [];
      cleared[0] = cleared[1] = cleared[2] = 0; //set a cleared flag for each field
      function clearField(t){                   //declaring the array outside of the
      if(! cleared[t.id]){                      // function makes it static and global
          cleared[t.id] = 1;  // you could use true and false, but that's more typing
          t.value='';         // with more chance of typos
          t.style.color='#fff';
          }
      }

    </script>

  </body>
</html>
