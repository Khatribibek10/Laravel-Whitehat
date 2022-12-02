
<!--<div class="container text-center">-->
             <div class="row">

             <div class="col-md-4">
                <img src="https://img.youtube.com/vi/<?php echo $row_project['project_link']; ?>/hqdefault.jpg" class="img-fluid"  alt="image">
                <img src="assets/icons/play-button.png" alt="play-button"  class="play-btn" data-bs-toggle="modal" data-bs-target="#<?php echo $row_project['project_link'];?>" data-bs-whatever="@mdo">
             </div>
        </div>
       <div class="modal fade" id="<?php echo $row_project['project_link'];  ?>" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-body">
      <?php  echo '<iframe width="768" height="432" 
            src="https://www.youtube.com/embed/'.$row_project['project_link'].'" 
            frameborder="0" allow="accelerometer; autoplay; playlist; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';?>
            
      </div>
      
    </div>
  </div>
</div>