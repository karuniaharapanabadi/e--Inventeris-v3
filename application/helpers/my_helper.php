<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function templete() {
	return 'base_url("assets/template/admin/")';
}

function is_login() {
	if (!empty($_SESSION['user'])) {
		return TRUE;
	} else {
		return FALSE;
	}
}

function is_admin() {
	if ($_SESSION['level'] != '100') {
		redirect('login');
		die;
	}
}

function is_akses_pengumuman() {
	if ($_SESSION['level'] != '1' or $_SESSION['level'] != '100') {
		return false;
	}
	else{
		return true;
	}
}


function no_store_cache() {
    $CI =& get_instance();
    if (!isset($CI->output)) {
        return;
    }

    $CI->output
        ->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0')
        ->set_header('Cache-Control: post-check=0, pre-check=0', false)
        ->set_header('Pragma: no-cache')
        ->set_header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');
}

function must_login() {
	no_store_cache();
	if (!is_login()) {
		redirect('login');
		die;
	}
}

function get_ip()
{
    return $_SERVER['REMOTE_ADDR'];
}

function pg_admin() {
	if ($_SESSION['level'] == '100') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_kepsek() {
	if ($_SESSION['level'] == '1') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_wakasek() {
	if ($_SESSION['level'] == '2') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_katas() {
	if ($_SESSION['level'] == '3') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_kalab() {
	if ($_SESSION['level'] == '4') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_kapus() {
	if ($_SESSION['level'] == '5') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_pelab() {
	if ($_SESSION['level'] == '6') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_wali() {
	if ($_SESSION['level'] == '7') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_guru() {
	if ($_SESSION['level'] == '8') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_bk() {
	if ($_SESSION['level'] == '10') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_uks() {
	if ($_SESSION['level'] == '11') {
		return TRUE;
	} else {
		return FALSE;
	}
}

function pg_osis() {
	if ($_SESSION['level'] == '12') {
		return TRUE;
	} else {
		return FALSE;
	}
}