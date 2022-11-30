<?php 
                            $Msg = "";
                            if(isset($_GET['error']))
                            {
                                $Msg = " Error in adding Data ";
                                echo '<div class="alert alert-danger">'.$Msg.'</div>';
                            }

                            if(isset($_GET['success']))
                            {
                                $Msg = " Your Data Added Successfully ";
                                echo '<div class="alert alert-success">'.$Msg.'</div>';
                            }
                            if(isset($_GET['update']))
                            {
                                $Msg = "Your Data is updated Successfully ";
                                echo '<div class="alert alert-success">'.$Msg.'</div>';
                            }
                            if(isset($_GET['delete']))
                            {
                                $Msg = "Your Data is deleted Successfully ";
                                echo '<div class="alert alert-success">'.$Msg.'</div>';
                            }
                            

?>