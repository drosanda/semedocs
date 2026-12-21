<div id="page-content">
  <!-- Static Layout Header -->
  <div class="content-header">
    <div class="row">
      <div class="col-md-6">&nbsp;</div>
      <div class="col-md-6">
        <div class="btn-group pull-right">
          <a id="" href="<?=base_url_admin('perusahaan/masterdata/baru/')?>" class="btn btn-info"><i class="fa fa-plus"></i> Baru</a>
        </div>
      </div>
    </div>
  </div>
  <ul class="breadcrumb breadcrumb-top">
    <li>Admin</li>
    <li>Perusahaan</li>
    <li>Master Data</li>
  </ul>
  <!-- END Static Layout Header -->

  <!-- Content -->
  <div class="block full">
    <div class="block-title">
      <h4><strong>Master Data Perusahaan</strong></h4>
    </div>

    <div class="row row-filter">
      <div class="col-md-5">
        <label>Jenis</label>
        <select id="fl_utype" class="form-control">
          <option value="">-- Semua --</option>
          <?php $this->getThemeElement('perusahaan/masterdata/_option_utype', $__forward); ?>
        </select>
      </div>
      <div class="col-md-5">
        <label>Status</label>
        <select id="fl_is_active" class="form-control">
          <option value="">-- Semua --</option>
          <option value="1">Aktif</option>
          <option value="0">Tidak Aktif</option>
        </select>
      </div>
      <div class="col-md-1">&nbsp;</div>
      <div class="col-md-1">
        <label>&nbsp;</label>
        <button id="filter_button" class="btn btn-info btn-alt btn-block btn-submit">
          Filter <i class="fa fa-filter icon-submit"></i>
        </button>
      </div>
    </div>

    <div class="table-responsive">
      <table id="drTable" class="table table-vcenter table-condensed table-bordered">
        <thead>
          <tr>
            <th class="text-center">ID</th>
            <th>Jenis</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telp</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
  </div>
  <!-- END Content -->
</div>
