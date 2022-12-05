<!--<div class="container text-center">-->

<div class="row">

  <div class="col-md-4">
    <img src="https://img.youtube.com/vi/<?php echo $row_project['video_link']; ?>/hqdefault.jpg" class="img-fluid"
      alt="image">
    <img src="assets/icons/play-button.png" alt="play-button" class="play-btn" data-bs-toggle="modal"
      data-bs-target="#<?php echo $row_project['video_link']; ?>" data-bs-whatever="@mdo">
  </div>
</div>



<!-- Modal -->
<div class="modal fade modal-box" id="<?php echo $row_project['video_link']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">

        <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php echo '<iframe width="100%" height="400px" 
            src="https://www.youtube.com/embed/' . $row_project['video_link'] . '" 
            frameborder="0" allow="accelerometer; autoplay; playlist; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>'; ?>

      </div>

    </div>
  </div>
</div>

<script type="text/javascript">
  $(document).ready(function () {
    $(".btn-close").click(function () {
      $("#<?php echo $row_project['video_link']; ?>").empty();
      location.reload();
    });
  });
</script>