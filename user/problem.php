<?php
require('header.php');
?>

<div class="page-wrapper">

    <!-- Page body -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mt-5 cardprob">
                    <div class="card-body">
                        <h3 class="card-title text-center mb-4" style="font-size: 22px;">Tell Us Your Problem!</h3>
                        <form method="POST" action="submit_jobs.php">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="What's your problem?" name="problem" required>
                            </div>
                            <br>
                            <div class="button-container">
                                <a href="index.php" class="back-btn"><img src="images/back.png" alt="Back" height="50"></a>
                                <div class="button-wrapper">
                                    <button type="submit" name="addjob" class="btn btn-submit">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <div class="page-pretitle" id="runningTime">
                        <!-- real show time -->
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php
    require('footer.php');
    ?>