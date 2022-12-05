<?php
include '../../component/dbConnection.php';
$conn = OpenConn();

if (isset($_POST['submit'])) {


    //form details
    $portfolio_id = $_POST['portfolio_id'];
    $project_title = $_POST['project_title'];
    $project_category = $_POST['project_category'];
    $video_link = $_POST['video_link'];
    $project_status = $_POST['project_status'];

    $images = $_FILES['images'];

    # Number of images
    $num_of_imgs = count($images['name']);

    for ($i = 0; $i < $num_of_imgs; $i++) {

        # get the image info and store them in var
        $image_name = $images['name'][$i];
        $tmp_name = $images['tmp_name'][$i];
        $error = $images['error'][$i];

        # if there is not error occurred while uploading
        if ($error === 0) {

            # get image extension store it in var
            $img_ex = pathinfo($image_name, PATHINFO_EXTENSION);
            $img_ex_lc = strtolower($img_ex);
            $allowed_exs = array('jpg', 'jpeg', 'png');


            if (in_array($img_ex_lc, $allowed_exs)) {
                $new_img_name = uniqid('IMG-', true) . '.' . $img_ex_lc;

                # crating upload path on root directory
                $img_upload_path = '../../upload/project/' . $new_img_name;


                if (empty($portfolio_id) || empty($project_title) || empty($project_category) || empty($project_status)) {
                    echo "<script> alert('Field cannot be empty');document.location='../addProjectForm.php';</script>";
                } else {
                    //insert into database
                    $sql = "INSERT INTO project(portfolio_id, project_title, project_category, img_name, video_link, project_status) VALUES ('$portfolio_id','$project_title','$project_category','$new_img_name','$video_link','$project_status')";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute();

                    if ($stmt) {
                        header("Location: ../viewProject.php?success");
                        move_uploaded_file($tmp_name, $img_upload_path);

                    }
                }


            }
        } else {
            if (empty($portfolio_id) || empty($project_title) || empty($project_category) || empty($project_status)) {
                echo "<script> alert('Field cannot be empty');document.location='../addProjectForm.php';</script>";
            } else {
                //insert into database
                $sql = "INSERT INTO project(portfolio_id, project_title, project_category, img_name, video_link, project_status) VALUES ('$portfolio_id','$project_title','$project_category',' ','$video_link','$project_status')";
                $stmt = $conn->prepare($sql);
                $stmt->execute();

                if ($stmt) {
                    header("Location: ../viewProject.php?success");
                    move_uploaded_file($tmp_name, $img_upload_path);

                }
            }

        }
    }
}



?>