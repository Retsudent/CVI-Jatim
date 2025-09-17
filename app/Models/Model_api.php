<?php

namespace App\Models;

use CodeIgniter\Model;

class Model_api extends Model
{
	function __construct()
	{
		parent::__construct();
	}
	
	public function getTransaksi($id)
	{
		return $this->db->query("SELECT id_billing, id_tiket, idx_tiket, status_bayar, tgl_tiket, tgl_bayar, tgl_reff, no_reff, 
		customer, telpcustomer, nama_wisata, cp_wisata, nama_kategori, jumlah_tiket, amount_tiket
		from tiket a inner join wisata b
		ON a.id_wisata=b.id_wisata inner join mkategori c
		ON b.id_kategori=c.id_kategori where id_billing='$id'")->getResult();
	}

	public function getTransaksiLunas($id)
	{
		return $this->db->query("SELECT * FROM tiket a inner join tiket_qris b
		ON a.idx_tiket=b.idx_tiket where b.billnumber='$id' and a.status_bayar='1'")->getResult();
	}

	public function getCekBayarQR($id)
	{
		return $this->db->query("SELECT id_billing, status_bayar from tiket where id_billing='$id'");
	}

	public function UpdateTransaksi($data, $id)
	{
		//$this->db->limit(1);
		$db = db_connect();
		$builder = $db->table('tiket');
		$builder->where('id_billing', $id);
		$builder->where('status_bayar', 0);
		$builder->update($data);
		return $db->affectedRows();
	}

	// CRUD DATA
	public function getAllData($table)
	{
		$db = db_connect();
		$builder = $db->table($table);
		return $builder->get()->getResult();
	}
	public function getSelectedData($table, $data)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$query = $builder->getWhere($data);
		return $query;
		//return $query->getResult();
	}
	function updateData($table, $data, $field_key)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$builder->where($field_key, $field_key);
		$builder->update($data);
	}
	function deleteData($table, $data)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$builder->where($data);
		$builder->delete();
	}
	function insertData($table, $data)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$builder->insert($data);
	}
	function manualQuery($q)
	{
		return $this->db->query($q);
	}
	function CountData($table)
	{
		$db = db_connect();
		$builder = $db->table($table);
		return $builder->countAll($table);
	}

	function CountWhere($table, $data)
	{
		$db = db_connect();
		$builder = $db->table($table);
		$result = $builder->where($data)->get();
		$numRows = $result->getNumRows();
		return $numRows;
	}
}
