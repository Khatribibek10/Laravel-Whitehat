<?php include 'component/admin_header.php'; ?>

<section class="main">

<?php include 'component/admin_sidebar.php'; ?>
    <!--Main Content Start-->
    <div class="main--content">
        <div class="overview">
            <div class="title">
                <h2 class="section--title">Welcome, <span style="color: black;">Admin</span></h2>
            </div>

            <!--Dashboard Cards-->
            <div class="cards">
                <div class="card card-1">
                    <div class="card--data">
                        <div class="card--content">
                            <h5 class="card--title">Total Contacts</h5>
                            <h1>0</h1>
                        </div>
                    </div>
                </div>
                <div class="card card-2">
                    <div class="card--data">
                        <div class="card--content">
                            <h5 class="card--title">New Contacts</h5>
                            <h1>0</h1>
                        </div>
                    </div>
                </div>
                <div class="card card-3">
                    <div class="card--data">
                        <div class="card--content">
                            <h5 class="card--title">New Contacts</h5>
                            <h1>0</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--Statement Section Started-->
        <div class="recent--statement">
            <div class="title">
                <h2 class="section--title">Recent Projects</h2>
                <a href="#">
                    <button class="btn-viewAll">View All</button>
                </a>

            </div>
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th>Project Title</th>
                            <th>Company</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>

                        <tr>
                            <td>Hero Honda</td>
                            <td>K ma hancy haina ra</td>
                            <td>review</td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?php include 'component/admin_footer.php'; ?>