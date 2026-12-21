<?php
  //loading library
  $vendorDirPath = (SEMEROOT . 'kero/lib/phpoffice/vendor/');
  $vendorDirPath = realpath($vendorDirPath);
  require_once $vendorDirPath . '/autoload.php';

  use PhpOffice\PhpSpreadsheet\Spreadsheet;
  use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

  /**
  * Controller untuk Pengiriman
  *
  * @version 1.0.0
  *
  * @package Laporan\Front
  * @since 1.0.0
  */
  class Pengiriman extends \JI_Controller
  {
      public $use_cache = 0;

      public function __construct()
      {
          parent::__construct();
          $this->setTheme('front');
          $this->current_parent = 'laporan';
          $this->current_page = 'laporan_pengiriman';
          $this->load('front/d_kirim_model', 'dkm');
      }

      public function index()
      {
          $data = $this->__init();
          if (!$this->user_login) {
              redir(base_url('login'));
              die();
          }

          $this->setTitle('Laporan: Pengiriman ' . $this->config_semevar('site_suffix'));
          $this->putThemeContent("laporan/pengiriman/home_modal", $data);
          $this->putThemeContent("laporan/pengiriman/home", $data);
          $this->putJsContent("laporan/pengiriman/home_bottom", $data);
          $this->loadLayout('col-2-left', $data);
          $this->render();
      }

      public function download_xls()
      {
          $data = $this->__init();
          if (!$this->user_login) {
              redir(base_url('login'));
              die();
          }

          $start_date = $this->input->request('start_date');
          $end_date = $this->input->request('end_date');

          if (strlen($start_date) != 10 || strlen($end_date) != 10) {
              echo 'Rentang waktu tanggal wajib diisi';
              die();
          }

          $start_date = date("Y-m-d", strtotime($start_date));
          $end_date = date("Y-m-d", strtotime($end_date));

          // Prepare date range
          $tgl_save = str_replace('-', '', $start_date) . '-' . str_replace('-', '', $end_date);
          $tgl = 'Periode: ' . $this->__dateIndonesia($start_date, 'tanggal') . ' - ' . $this->__dateIndonesia($end_date, 'tanggal');

          //filename builder
          $save_dir = $this->__checkDir(date("Y/m", strtotime($end_date)));
          $save_file = 'laporan-pengiriman-barang' . '-' . $tgl_save;
          $save_file = str_replace(' ', '', str_replace('/', '', strtolower($save_file)));

          //preset array gaya kolom
          $style = array('horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
          $styleborder = array(
              'borders' => array(
                  'outline' => array(
                      'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                  )
              )
          );
          $judul_utama_sty = array(
              'font'  => array(
                  'bold'  => true,
                  'size'  => 12,
                  'name'  => 'Arial'
              ),
              'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
          );
          $judul_bold = array(
              'font'  => array(
                  'bold'  => true
              ),
              'borders' => array(
                  'outline' => array(
                      'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                  )
              ),
              'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
          );

          //create object xls
          $objPHPExcel = new Spreadsheet();
          $objWorkSheet = $objPHPExcel->setActiveSheetIndex(0);

          //pengaturan lebar kolom
          $objWorkSheet->getColumnDimension('A')->setWidth(5);
          $objWorkSheet->getColumnDimension('B')->setWidth(20);
          $objWorkSheet->getColumnDimension('C')->setWidth(30);
          $objWorkSheet->getColumnDimension('D')->setWidth(25);
          $objWorkSheet->getColumnDimension('E')->setWidth(25);
          $objWorkSheet->getColumnDimension('F')->setWidth(50);
          $objWorkSheet->getColumnDimension('G')->setWidth(35);
          $objWorkSheet->getColumnDimension('H')->setWidth(25);
          $objWorkSheet->getColumnDimension('I')->setWidth(25);
          $objWorkSheet->getColumnDimension('J')->setWidth(25);
          $objWorkSheet->getColumnDimension('K')->setWidth(25);
          $objWorkSheet->getColumnDimension('L')->setWidth(25);
          $objWorkSheet->getColumnDimension('M')->setWidth(50);

          //building xlsx
          $objWorkSheet->setCellValue('A2', strtoupper('Laporan Pengiriman Barang'))->mergeCells('A2:M2');
          $objWorkSheet->getStyle('A2')->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('A2:M2')->applyFromArray($judul_utama_sty);

          $objWorkSheet->setCellValue('A3', $tgl)->mergeCells('A3:M3');
          $objWorkSheet->getStyle('A3')->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('A3:M3')->applyFromArray($style);

          $objWorkSheet->setCellValue('A4', '')->mergeCells('A4:M4');

          //header
          $objWorkSheet
              ->setCellValue('A5', 'No.')
              ->setCellValue('B5', 'Tanggal')
              ->setCellValue('C5', 'Driver')
              ->setCellValue('D5', 'Merk Kendaraan')
              ->setCellValue('E5', 'Plat Nomor Kendaraan')
              ->setCellValue('F5', 'Nama Kendaraan')
              ->setCellValue('G5', 'SKU')
              ->setCellValue('H5', 'Jumlah Muatan')
              ->setCellValue('I5', 'Berat Muatan')
              ->setCellValue('J5', 'Jam Keluar Kendaraan')
              ->setCellValue('K5', 'Jam Masuk Kendaraan')
              ->setCellValue('L5', 'Tujuan Pengiriman')
              ->setCellValue('M5', 'Kab/Kota Pengiriman');

          //setting gaya untuk header
          $objWorkSheet->getStyle('A5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('B5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('C5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('D5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('E5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('F5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('G5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('H5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('I5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('J5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('K5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('L5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);
          $objWorkSheet->getStyle('M5')->applyFromArray($judul_bold)->getAlignment()->applyFromArray($style);

          //set baris secara programming
          $i = 6;
          $nomor = 1;

          $kirim = $this->dkm->getKirimXls($start_date, $end_date);

          //cek data ada ga nya
          if (count($kirim)) {
              //iterasikan data
              foreach ($kirim as $row) {
                  $objWorkSheet->setCellValue('A' . $i, $nomor);
                  $objWorkSheet->setCellValue('B' . $i, $row->cdate);
                  $objWorkSheet->setCellValue('C' . $i, $row->driver);
                  $objWorkSheet->setCellValue('D' . $i, $row->merk);
                  $objWorkSheet->setCellValue('E' . $i, $row->no_pol);
                  $objWorkSheet->setCellValue('F' . $i, $row->kendaraan);
                  $objWorkSheet->setCellValue('G' . $i, $row->SKU);
                  $objWorkSheet->setCellValue('H' . $i, $row->jumlah_muatan);
                  $objWorkSheet->setCellValue('I' . $i, $row->berat);
                  $objWorkSheet->setCellValue('J' . $i, $row->jam_keluar);
                  $objWorkSheet->setCellValue('K' . $i, $row->jam_masuk);
                  $objWorkSheet->setCellValue('L' . $i, $row->tujuan);
                  $objWorkSheet->setCellValue('M' . $i, $row->KabKota);

                  //set border ke masing2 kolom
                  $objWorkSheet->getStyle('A' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('B' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('C' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('D' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('E' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('F' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('G' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('H' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('I' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('J' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('K' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('L' . $i)->applyFromArray($styleborder);
                  $objWorkSheet->getStyle('M' . $i)->applyFromArray($styleborder);

                  $i++;
                  $nomor++;
              }
          } else {
              $objWorkSheet->setCellValue('A' . $i, 'Tidak ada data')->mergeCells('A' . $i . ':M' . $i);
              $objWorkSheet->getStyle('A' . $i . ':M' . $i)->applyFromArray($styleborder);
          }

          $objWriter = new Xlsx($objPHPExcel);
          if (file_exists($save_dir . '/' . $save_file . '.xlsx')) {
              unlink($save_dir . '/' . $save_file . '.xlsx');
          }
          $objWriter->save($save_dir . '/' . $save_file . '.xlsx');

          $this->__forceDownload($save_dir . '/' . $save_file . '.xlsx');
      }
  }
