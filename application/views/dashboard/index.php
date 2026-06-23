```php
<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">Home</li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

           
            <div class="welcome-box mb-4">
                <h3>
                    👋 Selamat Datang,
                    <?= $this->session->userdata('full_name') ?: $this->session->userdata('name'); ?>
                </h3>
                <p class="mb-0">
                    Kelola artikel, materi pembelajaran, dan data pengguna melalui dashboard ini.
                </p>
            </div>

         
            <div class="row">

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card bg-info">
                        <div class="card-body">
                            <h2><?= $total_articles ?></h2>
                            <p>Total Artikel</p>
                            <i class="fas fa-newspaper fa-3x"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card bg-success">
                        <div class="card-body">
                            <h2><?= $total_published ?></h2>
                            <p>Published</p>
                            <i class="fas fa-check-circle fa-3x"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card bg-warning">
                        <div class="card-body">
                            <h2><?= $total_draft ?></h2>
                            <p>Draft</p>
                            <i class="fas fa-edit fa-3x"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card bg-primary">
                        <div class="card-body">
                            <h2><?= $total_materials ?></h2>
                            <p>Total Materi</p>
                            <i class="fas fa-book fa-3x"></i>
                        </div>
                    </div>
                </div>

                <?php if ($this->session->userdata('role') === 'admin'): ?>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card bg-danger">
                        <div class="card-body">
                            <h2><?= $total_users ?></h2>
                            <p>Total User</p>
                            <i class="fas fa-users fa-3x"></i>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            <!-- Grafik -->
            <div class="card shadow border-0 mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar"></i>
                        Statistik Sistem
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="dashboardChart" height="100"></canvas>
                </div>
            </div>

            
            <div class="card shadow-lg border-0">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-newspaper"></i>
                        Artikel Terbaru
                    </h3>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Judul</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($recent_articles as $i => $article): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= html_escape($article->title) ?></td>
                                <td><?= html_escape($article->author_name) ?></td>
                                <td>
                                    <span class="badge badge-<?= $article->status ?>">
                                        <?= ucfirst($article->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= date('d M Y H:i', strtotime($article->created_at)) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('dashboardChart'), {
    type: 'bar',
    data: {
        labels: ['Artikel', 'Published', 'Draft', 'Materi'],
        datasets: [{
            label: 'Jumlah Data',
            data: [
                <?= $total_articles ?>,
                <?= $total_published ?>,
                <?= $total_draft ?>,
                <?= $total_materials ?>
            ]
        }]
    }
});
</script>

<?php $this->load->view('layouts/footer'); ?>
```
