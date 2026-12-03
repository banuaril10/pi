<?php

$cmd_hris = ['CREATE TABLE m_pi_hris (
						nik varchar(50) NULL,
						nama varchar(150) NULL
					);'
];

$result_hris = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'm_pi_hris'");
if ($result_hris->rowCount() == 0) {
	foreach ($cmd_hris as $r) {

		$connec->exec($r);
	}

}

$cmd_cash = ['CREATE TABLE public.cash_in (
						cashinid character varying(32) DEFAULT public.get_uuid() NOT NULL PRIMARY KEY,
						org_key character varying(32),
						userid character varying(32),
						nama_insert character varying(50),
						cash numeric DEFAULT 0 NOT NULL,
						insertdate timestamp without time zone,
						status character varying(10),
						approvedby character varying(50),
						syncnewpos numeric DEFAULT 0 NOT NULL,
						setoran numeric DEFAULT 0 NOT NULL
					);'
];

$cmd_alter_cash = ['ALTER TABLE cash_in ADD COLUMN IF NOT EXISTS syncnewpos numeric DEFAULT 0 NOT NULL;', 'ALTER TABLE cash_in ADD COLUMN IF NOT EXISTS setoran numeric DEFAULT 0 NOT NULL;'];


$cmd = ['CREATE TABLE public.m_pi (
						m_pi_key character varying(32) DEFAULT public.get_uuid() NOT NULL,
						ad_client_id character varying(32),
						ad_org_id character varying(32),
						isactived character varying(2),
						insertdate timestamp without time zone,
						insertby character varying(50),
						m_locator_id character varying(32),
						inventorytype character varying(30),
						name character varying(50),
						description character varying(255),
						movementdate timestamp without time zone,
						approvedby character varying(50),
						status character varying(20),
						issync boolean DEFAULT false,
						rack_name character varying(32),
						postby character varying(150),
						postdate timestamp without time zone,
						category numeric DEFAULT 1 NOT NULL,
						insertfrommobile character varying(15),
						insertfromweb character varying(15)
					);',
	'CREATE INDEX m_pi_m_pi_key_idx ON public.m_pi USING btree (m_pi_key);',
	'CREATE INDEX m_pi_name_idx ON public.m_pi USING btree (name);'
];

$cmd_alter = ['ALTER TABLE m_pi ADD COLUMN IF NOT EXISTS insertfrommobile varchar(15);', 'ALTER TABLE m_pi ADD COLUMN IF NOT EXISTS insertfromweb varchar(15);'];



$cmd2 = ['CREATE TABLE public.m_piline (
						m_piline_key character varying(32) DEFAULT public.get_uuid() NOT NULL,
						m_pi_key character varying(32),
						ad_client_id character varying(32),
						ad_org_id character varying(32),
						isactived character varying(2),
						insertdate timestamp without time zone,
						insertby character varying(50),
						postby character varying(50),
						postdate timestamp without time zone,
						m_storage_id character varying(32),
						m_product_id character varying(32),
						sku character varying(50),
						qtyerp numeric,
						qtycount numeric DEFAULT 0,
						issync integer DEFAULT 0,
						status numeric DEFAULT 0,
						verifiedcount numeric DEFAULT 0,
						qtysales numeric DEFAULT 0,
						price numeric DEFAULT 0,
						status1 numeric DEFAULT 0,
						qtysalesout numeric DEFAULT 0,
						barcode varchar(30)
					);',
	'CREATE INDEX m_piline_insertdate_idx ON public.m_piline USING btree (insertdate);',
	'CREATE INDEX m_piline_m_pi_key_idx ON public.m_piline USING btree (m_pi_key);',
	'CREATE INDEX m_piline_sku_idx ON public.m_piline USING btree (sku);'
];



$cmd_promo_grosir = ['
					CREATE TABLE public.pos_mproductdiscountgrosir (
						pos_mproductdiscountgrosir_key varchar(32) NOT NULL DEFAULT get_uuid(),
						ad_mclient_key varchar(32) NULL,
						ad_morg_key varchar(32) NULL,
						isactived varchar(2) NULL,
						insertdate timestamp NULL,
						insertby varchar(50) NULL,
						postby varchar(50) NULL,
						postdate timestamp NULL,
						discountname varchar(30) NULL,
						sku varchar(32) NULL,
						discount_1 numeric NULL,
						discount_2 numeric NULL,
						discount_3 numeric NULL,
						fromdate date NULL,
						todate date NULL,
						limitamount numeric NULL,
						ispromo bool NULL,
						CONSTRAINT pos_mproductdiscountgrosir_key PRIMARY KEY (pos_mproductdiscountgrosir_key)
					);
					CREATE INDEX pos_mproductdiscountgrosir_fromdate_idx ON public.pos_mproductdiscountgrosir USING btree (fromdate);
					CREATE INDEX pos_mproductdiscountgrosir_sku_idx ON public.pos_mproductdiscountgrosir USING btree (sku);
					CREATE INDEX pos_mproductdiscountgrosir_todate_idx ON public.pos_mproductdiscountgrosir USING btree (todate);'
];


$result_grosir = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'pos_mproductdiscountgrosir'");
if ($result_grosir->rowCount() == 1) {


} else {

	foreach ($cmd_promo_grosir as $r1) {

		$connec->exec($r1);
	}


}


$cmd_promo_grosir_new = ['
					CREATE TABLE public.pos_mproductdiscountgrosir_new (
						pos_mproductdiscountgrosir_key varchar(32) NOT NULL DEFAULT get_uuid(),
						ad_mclient_key varchar(32) NULL,
						ad_morg_key varchar(32) NULL,
						isactived varchar(2) NULL,
						insertdate timestamp NULL,
						insertby varchar(50) NULL,
						postby varchar(50) NULL,
						postdate timestamp NULL,
						discountname varchar(30) NULL,
						sku varchar(32) NULL,
						discount numeric NULL,
						minbuy numeric NULL,
						fromdate date NULL,
						todate date NULL,
						limitamount numeric NULL,
						ispromo bool NULL,
						CONSTRAINT pos_mproductdiscountgrosir_new_key PRIMARY KEY (pos_mproductdiscountgrosir_key)
					);
					CREATE INDEX pos_mproductdiscountgrosir_new_fromdate_idx ON public.pos_mproductdiscountgrosir_new USING btree (fromdate);
					CREATE INDEX pos_mproductdiscountgrosir_new_sku_idx ON public.pos_mproductdiscountgrosir_new USING btree (sku);
					CREATE INDEX pos_mproductdiscountgrosir_new_todate_idx ON public.pos_mproductdiscountgrosir_new USING btree (todate);'
];


$result_grosir_new = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'pos_mproductdiscountgrosir_new'");
if ($result_grosir_new->rowCount() == 1) {


} else {

	foreach ($cmd_promo_grosir_new as $r1) {

		$connec->exec($r1);
	}


}


$cmd2_alter_piline = ['ALTER TABLE m_piline ADD COLUMN IF NOT EXISTS barcode varchar(30);'];
$cmd2_alter_piline1 = ['ALTER TABLE m_piline ADD COLUMN IF NOT EXISTS hargabeli numeric;'];

$cmd_alter_salesline = ['ALTER TABLE pos_dsalesline ADD COLUMN IF NOT EXISTS status_sales numeric DEFAULT 0 NOT NULL;'];

foreach ($cmd_alter_salesline as $r) {
	$connec->exec($r);
}

$cmd3 = ['CREATE TABLE public.m_pi_sales (
						tanggal timestamp without time zone,
						status_sales numeric DEFAULT 0
					);'
];

$inv_temp = ['CREATE TABLE public.inv_temp (
						sku varchar NULL,
						qty numeric NULL,
						filename varchar NULL,
						tanggal timestamp NULL,
						status numeric NULL
						);'
];

$cmd_stock = ['CREATE TABLE public.m_pi_stock (tanggal TIMESTAMP,
						status_sync_stok character varying(2));'
];


$result = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'm_pi_stock'");
if ($result->rowCount() == 1) {

} else {


	foreach ($cmd_stock as $r) {

		$connec->exec($r);
	}


}


$result_ci = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'cash_in'");
if ($result_ci->rowCount() == 1) {
	foreach ($cmd_alter_cash as $r) {

		$connec->exec($r);
	}

} else {


	foreach ($cmd_cash as $r) {

		$connec->exec($r);
	}


}



$result = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'm_pi'");
if ($result->rowCount() == 1) {

	foreach ($cmd_alter as $r) {

		$connec->exec($r);
	}


} else {


	foreach ($cmd as $r) {

		$connec->exec($r);
	}


}




$result1 = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'm_piline'");
if ($result1->rowCount() == 1) {

	foreach ($cmd2_alter_piline as $r1) {

		$connec->exec($r1);
	}

	foreach ($cmd2_alter_piline1 as $r1) {

		$connec->exec($r1);
	}
} else {

	foreach ($cmd2 as $r1) {

		$connec->exec($r1);
	}


}

$result2 = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'm_pi_sales'");
if ($result2->rowCount() == 1) {

} else {

	foreach ($cmd3 as $r2) {

		$connec->exec($r2);
	}


}

$result_inv = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'inv_temp'");
if ($result_inv->rowCount() == 1) {

} else {

	foreach ($inv_temp as $rr) {

		$connec->exec($rr);
	}


}


$cmd5 = ["CREATE TABLE public.m_piversion (
								value character varying(10),
								link_ppob text
								
						);",
	"insert into m_piversion (value) VALUES ('1')"
];

$result4 = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'm_piversion'");
if ($result4->rowCount() == 1) {
	$connec->exec('ALTER TABLE m_piversion ADD COLUMN IF NOT EXISTS link_ppob text;');
} else {
	foreach ($cmd5 as $r) {
		$connec->exec($r);
	}
}


$cmd_grab = ["CREATE TABLE m_grab_sku (sku character varying(25) primary key, stock character varying(10));"];


$result_grab = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'm_grab_sku'");
if ($result_grab->rowCount() == 1) {

} else {
	foreach ($cmd_grab as $r) {
		$connec->exec($r);
	}
}


$cmd4 = ['CREATE TABLE public.m_pi_users (
							ad_muser_key character varying(50),
							isactived numeric DEFAULT 1,
							userid character varying(32),
							username character varying(32),
							userpwd character varying(100),
							ad_org_id character varying(32),
							name character varying(32)
						);'
];

$result3 = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'm_pi_users'");
if ($result3->rowCount() == 1) {
	$cek = $connec->query("select * from m_pi_users");
	$cek_cek = $connec->query("select * from m_pi_users where ad_muser_key = '112233445566'");
	$cekuserglobal = $connec->query("select * from m_pi_users where userid = 'akunglobalit'");
	$cekuserpromo = $connec->query("select * from m_pi_users where userid = 'adminpromo'");
	$cekusermkt = $connec->query("select * from m_pi_users where userid = 'akunmarketing'");
	$cekuserbac = $connec->query("select * from m_pi_users where userid = 'akunbac'");
	$count = $cek->rowCount();
	$count1 = $cek_cek->rowCount();
	$count2 = $cekuserglobal->rowCount();
	$count3 = $cekuserpromo->rowCount();
	$count4 = $cekusermkt->rowCount();
	$count5 = $cekuserbac->rowCount();

	if ($count5 == 0) {
		$sqll = "select ad_morg_key from ad_morg where postby = 'SYSTEM'";
		$results = $connec->query($sqll);

		foreach ($results as $r) {

			$connec->query("INSERT INTO public.m_pi_users
								(ad_muser_key, isactived, userid, username, userpwd, ad_org_id, name)
								VALUES ('BAC123', 1, 'akunbac', 'Akun BAC', '8252b14572f9575795082c43d3448c9051992e834c22872c878420e0676684ed', '" . $r['ad_morg_key'] . "', 'BAC')");
		}
	}

	if ($count4 == 0) {
		$sqll = "select ad_morg_key from ad_morg where postby = 'SYSTEM'";
		$results = $connec->query($sqll);

		foreach ($results as $r) {

			$connec->query("INSERT INTO public.m_pi_users
				(ad_muser_key, isactived, userid, username, userpwd, ad_org_id, name)
				VALUES ('MKT123', 1, 'akunmarketing', 'Akun Marketing', '8252b14572f9575795082c43d3448c9051992e834c22872c878420e0676684ed', '" . $r['ad_morg_key'] . "', 'Marketing')");
		}




	}

	if ($count2 == 0) {
		$sqll = "select ad_morg_key from ad_morg where postby = 'SYSTEM'";
		$results = $connec->query($sqll);

		foreach ($results as $r) {

			$connec->query("INSERT INTO public.m_pi_users
				(ad_muser_key, isactived, userid, username, userpwd, ad_org_id, name)
				VALUES ('11223344556677', 1, 'akunglobalit', 'Akun Global IT', 'c7bdc42c36be574a4f01c225e89161660443a216061b99fcc2fea9346304a8cc', '" . $r['ad_morg_key'] . "', 'Ka. Toko')
				");
		}




	}


	if ($count3 == 0) {

		$sqll1 = "select ad_morg_key from ad_morg where postby = 'SYSTEM'";
		$results1 = $connec->query($sqll1);

		foreach ($results1 as $r1) {

			$connec->query("INSERT INTO public.m_pi_users
				(ad_muser_key, isactived, userid, username, userpwd, ad_org_id, name)
				VALUES('adminpromo', 1, 'adminpromo', 'Admin Promo', '8252b14572f9575795082c43d3448c9051992e834c22872c878420e0676684ed', '" . $r1['ad_morg_key'] . "', 'Promo'),
				('112233445566', 1, 'akuncekharga', 'Cek Harga Idol', '8252b14572f9575795082c43d3448c9051992e834c22872c878420e0676684ed', '" . $r1['ad_morg_key'] . "', 'Ka. Toko'),
				('1122334455667788', 1, 'akunglobalauditnihbos', 'Akun Global Audit', '8252b14572f9575795082c43d3448c9051992e834c22872c878420e0676684ed', '" . $r1['ad_morg_key'] . "', 'Audit');");
		}

	}

	if ($count == 0) {

		echo '<button style="width: 100%" type="button" id="sync" class="btn btn-success" onclick="syncUser();">Sync Users</button>';
	}



} else {


	foreach ($cmd4 as $r) {

		$create = $connec->exec($r);

		if ($create) {
			// echo '<button type="button" id="sync" class="btn btn-success" onclick="syncUser();">Sync Users</button>';
			$cek = $connec->query("select * from m_pi_users ");
			$count = $cek->rowCount();

			if ($count == 0) {

				echo '<button style="width: 100%" type="button" id="sync" class="btn btn-success" onclick="syncUser();">Sync Users</button>';
			}

		}



	}


}


$cmd_alter_tag = ['ALTER TABLE pos_mproduct ADD COLUMN IF NOT EXISTS tag varchar(25);'];

foreach ($cmd_alter_tag as $r) {
	$connec->exec($r);
}


$cmd_alter_dtempbuyget = ['ALTER TABLE pos_dtempbuyget ADD discount numeric NULL DEFAULT 0;'];

$result_bg = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'pos_dtempbuyget'");
if ($result_bg->rowCount() == 1) {
	foreach ($cmd_alter_dtempbuyget as $r) {

		$connec->exec($r);
	}

}


$cmd_alter_pos_mproductbuyget = ['ALTER TABLE pos_mproductbuyget ADD discount numeric NULL DEFAULT 0;'];

$result_bg1 = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'pos_mproductbuyget'");
if ($result_bg1->rowCount() == 1) {
	foreach ($cmd_alter_pos_mproductbuyget as $r) {

		$connec->exec($r);
	}

}

$inv_temp_nasional = ['CREATE TABLE public.inv_temp_nasional (
						id varchar not null primary key,
						sku varchar NULL,
						qty numeric NULL,
						tanggal timestamp NULL,
						status numeric NULL,
						user_input varchar NULL
						);',
	'CREATE INDEX inv_temp_nasional_idx ON public.inv_temp_nasional USING btree (sku)'
];


$cmd_alter_inv_temp_nasional = ['ALTER TABLE inv_temp_nasional ADD filename varchar NULL;'];
$result_inv = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'inv_temp_nasional'");
if ($result_inv->rowCount() == 0) {
	foreach ($inv_temp_nasional as $rr) {

		$connec->exec($rr);
	}
} else {

	foreach ($cmd_alter_inv_temp_nasional as $r) {

		$connec->exec($r);
	}

}

$inv_temp_nasional_header = ['CREATE TABLE public.inv_temp_nasional_header (
						id varchar not null primary key,
						name varchar null,
						tanggal timestamp NULL,
						toko varchar NULL,
						user_input varchar NULL
						);',
	'CREATE INDEX inv_temp_nasional_header_idx ON public.inv_temp_nasional_header USING btree (sku)'
];

$result_inv = $connec->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'inv_temp_nasional_header'");
if ($result_inv->rowCount() == 0) {
	foreach ($inv_temp_nasional_header as $rr) {

		$connec->exec($rr);
	}
}


$cmd_alter_sync_transit = [
	'ALTER TABLE pos_dsales ADD COLUMN IF NOT EXISTS status_intransit varchar(2);',
	'ALTER TABLE pos_dsalesline ADD COLUMN IF NOT EXISTS status_intransit varchar(2);',
	'ALTER TABLE pos_dsalesdeleted ADD COLUMN IF NOT EXISTS status_intransit varchar(2);',
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS status_intransit varchar(2);',
	'ALTER TABLE pos_dshopsales ADD COLUMN IF NOT EXISTS status_intransit varchar(2);',
	'ALTER TABLE pos_mproduct ADD COLUMN IF NOT EXISTS idcat int;',
	'ALTER TABLE pos_mproduct ADD COLUMN IF NOT EXISTS idsubcat int;',
	'ALTER TABLE pos_mproduct ADD COLUMN IF NOT EXISTS idsubitem int;',
	'ALTER TABLE pos_mproductdiscount ADD COLUMN IF NOT EXISTS jenis_promo varchar(20);',
	'ALTER TABLE pos_mproductdiscountgrosir_new ADD COLUMN IF NOT EXISTS jenis_promo varchar(20);',
	'ALTER TABLE pos_mproductbuyget ADD COLUMN IF NOT EXISTS jenis_promo varchar(20);',
	'ALTER TABLE pos_medc ADD COLUMN IF NOT EXISTS jenis varchar(20);',
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS ppobamount numeric DEFAULT 0;',
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS ppobcashamount numeric DEFAULT 0;',
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS ppobdebitamount numeric DEFAULT 0;',
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS ppobcreditamount numeric DEFAULT 0;',
	'ALTER TABLE pos_dshopsales ADD COLUMN IF NOT EXISTS ppobamount numeric DEFAULT 0;',
	'ALTER TABLE pos_dshopsales ADD COLUMN IF NOT EXISTS ppobcashamount numeric DEFAULT 0;',
	'ALTER TABLE pos_dshopsales ADD COLUMN IF NOT EXISTS ppobdebitamount numeric DEFAULT 0;',
	'ALTER TABLE pos_dshopsales ADD COLUMN IF NOT EXISTS ppobcreditamount numeric DEFAULT 0;',
];

foreach ($cmd_alter_sync_transit as $r) {
	$connec->exec($r);
}




$inv_category_oracle = [
	'CREATE TABLE IF NOT EXISTS in_master_category (cat_id varchar NULL,category varchar NULL);',
	'CREATE TABLE IF NOT EXISTS in_master_categorysub (catsub_id varchar NULL,subcategory varchar NULL);',
	'CREATE TABLE IF NOT EXISTS in_master_categorysubitem (catsubitem_id varchar NULL,subitem varchar NULL);',
	'CREATE TABLE IF NOT EXISTS in_master_rack (rack_id varchar NULL,rack varchar NULL);',
	'CREATE TABLE IF NOT EXISTS otp_register (nohp varchar NULL,code varchar NULL, expired timestamp);'
];

foreach ($inv_category_oracle as $r) {
	$connec->exec($r);
}

$pos_dsales_log = [
	'CREATE TABLE pos_dsales_log (
	pos_dsales_key varchar(32) NOT NULL DEFAULT get_uuid(),
	ad_mclient_key varchar(32) NULL,
	ad_morg_key varchar(32) NULL,
	isactived varchar(2) NULL,
	insertdate timestamp NULL,
	insertby varchar(50) NULL,
	postby varchar(50) NULL,
	postdate timestamp NULL,
	pos_medc_key varchar(32) NULL,
	pos_dcashierbalance_key varchar(32) NULL,
	pos_mbank_key varchar(32) NULL,
	ad_muser_key varchar(32) NULL,
	billno varchar(50) NULL,
	billamount numeric NULL,
	paymentmethodname varchar(50) NULL,
	membercard varchar(50) NULL,
	cardno varchar(50) NULL,
	approvecode varchar(50) NULL,
	edcno varchar(50) NULL,
	bankname varchar(50) NULL,
	serialno numeric NULL,
	billstatus varchar(50) NULL,
	paycashgiven numeric NULL,
	paygiven numeric NULL,
	printcount int4 NULL,
	issync bool NULL,
	donasiamount numeric NULL,
	dpp numeric NULL,
	ppn numeric NULL,
	billcode varchar(20) NULL,
	ispromomurah bool NULL,
	point numeric NULL,
	pointgive numeric NULL,
	membername varchar(255) NULL,
	status_intransit varchar(2) NULL,
	CONSTRAINT pos_dsales_log_pkey PRIMARY KEY (pos_dsales_key)
);',
	'CREATE INDEX pos_dsales_ad_morg_key_idx ON pos_dsales_log USING btree (ad_morg_key);',
	'CREATE INDEX pos_dsales_billcode_idx ON pos_dsales_log USING btree (billcode);',
	'CREATE INDEX pos_dsales_pos_dcashierbalance_key_idx ON pos_dsales_log USING btree (pos_dcashierbalance_key);',
	'CREATE INDEX pos_dsales_pos_mbank_key_idx ON pos_dsales_log USING btree (pos_mbank_key);',
	'CREATE INDEX pos_dsales_pos_medc_key_idx ON pos_dsales_log USING btree (pos_medc_key);'
];

foreach ($pos_dsales_log as $r) {
	$connec->exec($r);
}


$pos_dsalesline_log = [
	'CREATE TABLE pos_dsalesline_log (
	pos_dsalesline_key varchar(32) NOT NULL DEFAULT get_uuid(),
	ad_mclient_key varchar(32) NULL,
	ad_morg_key varchar(32) NULL,
	isactived varchar(2) NULL,
	insertdate timestamp(6) NULL,
	insertby varchar(50) NULL,
	postby varchar(50) NULL,
	postdate timestamp(6) NULL,
	pos_dsales_key varchar(32) NULL,
	billno varchar(50) NULL,
	seqno int4 NULL,
	sku varchar(50) NULL,
	qty numeric NULL,
	price numeric NULL,
	discount numeric NULL,
	amount numeric NULL,
	issync bool NULL,
	discountname varchar NULL,
	status_sales numeric NOT NULL DEFAULT 0,
	status_intransit varchar(2) NULL
);'
];

foreach ($pos_dsalesline_log as $r) {
	$connec->exec($r);
}


$send_to_pos_dsales = [
'CREATE OR REPLACE FUNCTION send_to_pos_dsales()
 RETURNS trigger
 LANGUAGE plpgsql
AS $function$
BEGIN
    INSERT INTO pos_dsales_log(pos_dsales_key, ad_mclient_key, ad_morg_key, isactived, insertdate, insertby, postby, 
    postdate, pos_medc_key, pos_dcashierbalance_key, pos_mbank_key, ad_muser_key, billno, billamount, 
    paymentmethodname, membercard, cardno, approvecode, edcno, bankname, serialno, billstatus, paycashgiven, 
    paygiven, printcount, issync, donasiamount, dpp, ppn, billcode, 
    ispromomurah, point, pointgive, membername, status_intransit)
    VALUES (OLD.pos_dsales_key, OLD.ad_mclient_key, OLD.ad_morg_key, OLD.isactived, OLD.insertdate, OLD.insertby, OLD.postby, OLD.
    postdate, OLD.pos_medc_key, OLD.pos_dcashierbalance_key, OLD.pos_mbank_key, OLD.ad_muser_key, OLD.billno, OLD.billamount, OLD.
    paymentmethodname, OLD.membercard, OLD.cardno, OLD.approvecode, OLD.edcno, OLD.bankname, OLD.serialno, OLD.billstatus, OLD.paycashgiven, OLD.
    paygiven, OLD.printcount, OLD.issync, OLD.donasiamount, OLD.dpp, OLD.ppn, OLD.billcode, OLD.
    ispromomurah, OLD.point, OLD.pointgive, OLD.membername, OLD.status_intransit);
    
    RETURN OLD; 
END;
$function$
;',
'DROP TRIGGER IF EXISTS trigger_send_to_pos_dsales ON public.pos_dsales;',
"CREATE TRIGGER trigger_send_to_pos_dsales
AFTER DELETE
ON public.pos_dsales
FOR EACH ROW
WHEN (OLD.isactived = '1')
EXECUTE procedure send_to_pos_dsales();"
];

foreach ($send_to_pos_dsales as $r) {
	$connec->exec($r);
}


$send_to_pos_dsalesline = [
	'CREATE OR REPLACE FUNCTION send_to_pos_dsalesline()
 RETURNS trigger
 LANGUAGE plpgsql
AS $function$
BEGIN
    INSERT INTO pos_dsalesline_log(pos_dsalesline_key, ad_mclient_key, ad_morg_key, isactived, insertdate, 
    insertby, postby, postdate, pos_dsales_key, billno, seqno, sku, qty, price, discount, amount, 
    issync, discountname, status_sales, status_intransit)
    VALUES (OLD.pos_dsalesline_key, OLD.ad_mclient_key, OLD.ad_morg_key, OLD.isactived, OLD.insertdate, OLD.
    insertby, OLD.postby, OLD.postdate, OLD.pos_dsales_key, OLD.billno, OLD.seqno, OLD.sku, OLD.qty, OLD.price, OLD.discount, OLD.amount, OLD.
    issync, OLD.discountname, OLD.status_sales, OLD.status_intransit);
    
    RETURN OLD; 
END;
$function$
;','create trigger trigger_send_to_pos_dsalesline after delete on public.pos_dsalesline for each row execute PROCEDURE send_to_pos_dsalesline()'
];

foreach ($send_to_pos_dsalesline as $r) {
	$connec->exec($r);
}


$remove_primary_edc_key = [
	'ALTER TABLE pos_medc DROP CONSTRAINT pos_medc_pkey'
];

foreach ($remove_primary_edc_key as $r) {
	$connec->exec($r);
}

$pos_dsales_ppob = [
	'CREATE TABLE public.pos_dsales_ppob (
	pos_dsales_key varchar(32) NOT NULL DEFAULT get_uuid(),
	ad_mclient_key varchar(32) NULL,
	ad_morg_key varchar(32) NULL,
	isactived varchar(2) NULL,
	insertdate timestamp NULL,
	insertby varchar(50) NULL,
	postby varchar(50) NULL,
	postdate timestamp NULL,
	pos_medc_key varchar(32) NULL,
	pos_dcashierbalance_key varchar(32) NULL,
	pos_mbank_key varchar(32) NULL,
	ad_muser_key varchar(32) NULL,
	billno varchar(50) NULL,
	billamount numeric NULL,
	paymentmethodname varchar(50) NULL,
	membercard varchar(50) NULL,
	cardno varchar(50) NULL,
	approvecode varchar(50) NULL,
	edcno varchar(50) NULL,
	bankname varchar(50) NULL,
	serialno numeric NULL,
	billstatus varchar(50) NULL,
	paycashgiven numeric NULL,
	paygiven numeric NULL,
	printcount int4 NULL,
	issync bool NULL,
	donasiamount numeric NULL,
	dpp numeric NULL,
	ppn numeric NULL,
	billcode varchar(20) NULL,
	ispromomurah bool NULL,
	point numeric NULL,
	pointgive numeric NULL,
	membername varchar(255) NULL,
	status_intransit varchar(2) NULL,
	keterangan text NULL,
	trxid varchar(75) NULL,
	reqid varchar NULL,
	CONSTRAINT pos_dsales_ppob_pkey PRIMARY KEY (pos_dsales_key)
);', 'create trigger trig_pos_dsales_update after
insert
    or
delete
    or
update
    on
    public.pos_dsales_ppob for each row execute procedure trig_pos_dcashierbalance_amount_update();',
	'CREATE TABLE public.in_struk_category_header (
			in_struk_category_header_id varchar(36) NOT NULL,
			fromdate date NULL,
			todate date NULL,
			category varchar(15) NULL,
			insertdate timestamp NULL,
			minprice numeric NULL,
			template text NULL,
			CONSTRAINT in_struk_category_header_pkey PRIMARY KEY (in_struk_category_header_id)
		);',
	'CREATE TABLE public.in_struk_sponsor (
		in_struk_sponsor_id varchar(36) NOT NULL,
		fromdate date NULL,
		todate date NULL,
		sku varchar(15) NULL,
		insertdate timestamp NULL,
		CONSTRAINT in_struk_sponsor_pkey PRIMARY KEY (in_struk_sponsor_id)
	);','CREATE TABLE public.pos_mproductdiscount_bundling (
	pos_mproductdiscount_key varchar(32) NOT NULL DEFAULT get_uuid(),
	ad_mclient_key varchar(32) NULL,
	ad_morg_key varchar(32) NULL,
	isactived varchar(2) NULL,
	insertdate timestamp(6) NULL,
	insertby varchar(50) NULL,
	postby varchar(50) NULL,
	postdate timestamp(6) NULL,
	discountname varchar(30) NULL,
	discounttype int4 NULL,
	sku varchar(32) NULL,
	discount numeric NULL,
	fromdate date NULL,
	todate date NULL,
	typepromo varchar(20) NULL,
	maxqty int4 NULL,
	headername varchar(100) NULL,
	jenis_promo varchar(20) NULL
);'
];

foreach ($pos_dsales_ppob as $r) {
	$connec->exec($r);
}



$pos_mproductdiscount_bundling = [
	'CREATE TABLE pos_mproductdiscount_bundling_header (
		pos_mproductdiscount_key varchar(32) NOT NULL DEFAULT get_uuid(),
		ad_mclient_key varchar(32) NULL,
		ad_morg_key varchar(32) NULL,
		bundling_code varchar(25) NULL,
		minbuy varchar(25) NULL,
		isactived varchar(2) NULL,
		insertdate timestamp(6) NULL,
		insertby varchar(50) NULL,
		postby varchar(50) NULL,
		postdate timestamp(6) NULL
	);'
];

foreach ($pos_mproductdiscount_bundling as $r) {
	$connec->exec($r);
}


$indexing_table_promo = [
	'CREATE INDEX IF NOT EXISTS idx_bundling_sku 
	ON pos_mproductdiscount_bundling (sku);',
	'CREATE INDEX IF NOT EXISTS idx_bundling_discountname 
	ON pos_mproductdiscount_bundling (discountname);',
	'CREATE INDEX IF NOT EXISTS idx_bundling_from_to_date 
	ON pos_mproductdiscount_bundling (fromdate, todate);',
	'CREATE INDEX IF NOT EXISTS idx_bundling_header_code 
	ON pos_mproductdiscount_bundling_header (bundling_code);',
	'CREATE INDEX IF NOT EXISTS idx_bundling_key 
	ON pos_mproductdiscount_bundling (pos_mproductdiscount_key);',
	'CREATE INDEX IF NOT EXISTS idx_bundling_header_key 
	ON pos_mproductdiscount_bundling_header (pos_mproductdiscount_key);'
];

foreach ($indexing_table_promo as $r) {
	$connec->exec($r);
}


$create_table_combo = [
	'CREATE TABLE IF NOT EXISTS pos_mcombo_promo_header (
		pos_mcombo_promo_header_key varchar(36) NOT NULL DEFAULT get_uuid(),
		promo_name varchar(100) NOT NULL,
		promo_type varchar(30) NULL DEFAULT \'BUY_2_PAY_HIGHEST\'::character varying,
		min_items int4 NULL DEFAULT 2,
		max_items int4 NULL DEFAULT 2,
		fromdate date NULL,
		todate date NULL,
		isactived varchar(1) NULL DEFAULT \'1\'::character varying,
		insertdate timestamp NULL DEFAULT now(),
		insertby varchar(50) NULL,
		postdate timestamp NULL,
		postby varchar(50) NULL,
		id_location varchar(10) NULL,
		CONSTRAINT pos_mcombo_promo_header_pkey PRIMARY KEY (pos_mcombo_promo_header_key)
	);',
	'CREATE TABLE IF NOT EXISTS pos_mcombo_promo_detail (
		pos_mcombo_promo_detail_key varchar(36) NOT NULL DEFAULT get_uuid(),
		pos_mcombo_promo_header_key varchar(36) NULL,
		sku varchar(50) NOT NULL,
		is_required varchar(1) NULL DEFAULT \'1\'::character varying,
		min_qty int4 NULL DEFAULT 1,
		insertdate timestamp NULL DEFAULT now(),
		insertby varchar(50) NULL,
		CONSTRAINT pos_mcombo_promo_detail_pkey PRIMARY KEY (pos_mcombo_promo_detail_key),
		CONSTRAINT pos_mcombo_promo_detail_pos_mcombo_promo_header_key_fkey FOREIGN KEY (pos_mcombo_promo_header_key) REFERENCES pos_mcombo_promo_header(pos_mcombo_promo_header_key)
	);'
];

foreach ($create_table_combo as $r) {
	$connec->exec($r);
}



$alter_tempsales = [
	'ALTER TABLE public.pos_dtempsalesline ADD COLUMN IF NOT EXISTS reference_id varchar NULL;'
];
foreach ($alter_tempsales as $r) {
	$connec->exec($r);
}

$create_voucher_store = [
'CREATE TABLE IF NOT EXISTS in_config_voucher_store (
	id serial4 NOT NULL,
	id_store varchar(50) NOT NULL,
	nominal numeric NOT NULL,
	max_qty int4 NULL DEFAULT 0,
	isactive bool NULL DEFAULT true,
	insertby varchar(50) NULL,
	insertdate timestamp NULL DEFAULT now(),
	updatedate timestamp NULL,
	CONSTRAINT in_config_voucher_store_pkey PRIMARY KEY (id)
);'
];
foreach ($create_voucher_store as $r) {
	$connec->exec($r);
}


//alter add column in_config_voucher_store = startdate, enddate
$alter_voucher_store = [
	'ALTER TABLE in_config_voucher_store ADD COLUMN IF NOT EXISTS startdate date;',
	'ALTER TABLE in_config_voucher_store ADD COLUMN IF NOT EXISTS enddate date;'
];
foreach ($alter_voucher_store as $r) {
	$connec->exec($r);
}



$create_price_tag = [
'CREATE TABLE IF NOT EXISTS price_tag_headers (
	id SERIAL PRIMARY KEY,
	header_number VARCHAR(50) UNIQUE NOT NULL,
	created_by VARCHAR(100) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	status VARCHAR(20) DEFAULT \'DRAFT\', -- DRAFT, COMPLETED
	total_items INTEGER DEFAULT 0
);',
'CREATE TABLE IF NOT EXISTS price_tag_items (
	id SERIAL PRIMARY KEY,
	header_id INTEGER REFERENCES price_tag_headers(id),
	sku VARCHAR(50) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);',
'CREATE INDEX IF NOT EXISTS idx_price_tag_header_number ON price_tag_headers(header_number);',
'CREATE INDEX IF NOT EXISTS idx_price_tag_items_header_id ON price_tag_items(header_id);',
'CREATE INDEX IF NOT EXISTS idx_price_tag_items_sku ON price_tag_items(sku);'
];	
foreach ($create_price_tag as $r) {
	$connec->exec($r);
}

$alter_price_tag = [
	'ALTER TABLE price_tag_headers ADD COLUMN IF NOT EXISTS description TEXT;'
];
foreach ($alter_price_tag as $r) {
	$connec->exec($r);
}



// CREATE INDEX pos_dsalesline_insertdate_idx ON public.pos_dsalesline USING btree (insertdate, sku);

$indexing_table_promo_new = [
	'CREATE INDEX IF NOT EXISTS pos_dsalesline_insertdate_idx ON public.pos_dsalesline USING btree (insertdate, sku);'
];
foreach ($indexing_table_promo_new as $r) {
	$connec->exec($r);
}

//ALTER TABLE m_pi ADD COLUMN length VARCHAR(50);

$cmd_alter_length = ['ALTER TABLE m_pi 
ALTER COLUMN rack_name TYPE VARCHAR(150);'
];
foreach ($cmd_alter_length as $r) {
	$connec->exec($r);
}


//tambahin indexing tp cek existing dlu CREATE INDEX pos_dsalesline_billno_idx ON public.pos_dsalesline USING btree (billno);
$indexing_table_billno = [
	'CREATE INDEX IF NOT EXISTS pos_dsalesline_billno_idx ON public.pos_dsalesline USING btree (billno);'
];

foreach ($indexing_table_billno as $r) {
	$connec->exec($r);
}


// CREATE TABLE pos_mvoucher_rule (
//     pos_mvoucher_rule_key varchar(32) PRIMARY KEY DEFAULT get_uuid(),
//     isactived varchar(2),
//     id_location varchar(10),
//     min_transaction numeric,
//     voucher_amount numeric,
//     valid_days int,
//     description varchar(255),
//     insertdate timestamp,
//     insertby varchar(50)
// );


$cmd_voucher_rule = [
	'CREATE TABLE IF NOT EXISTS pos_mvoucher_rule (
		pos_mvoucher_rule_key varchar(32) PRIMARY KEY DEFAULT get_uuid(),
		isactived varchar(2),
		id_location varchar(10),
		min_transaction numeric,
		voucher_amount numeric,
		valid_days int,
		description varchar(255),
		insertdate timestamp,
		insertby varchar(50),
		percent numeric default 0,
		limit_voucher numeric default 0
	);'
];
foreach ($cmd_voucher_rule as $r) {
	$connec->exec($r);
}



$cmd_dvoucher = [
	'CREATE TABLE IF NOT EXISTS pos_dvoucher (
		pos_dvoucher_key varchar(32) PRIMARY KEY DEFAULT get_uuid(),
		pos_dsales_key varchar(32),
		membercard varchar(50),
		voucher_amount numeric,
		voucher_code varchar(30),
		status varchar(20), -- NEW, USED, EXPIRED
		valid_from date,
		valid_until date,
		insertdate timestamp,
		useddate timestamp,
		percent numeric default 0,
		status_intransit varchar(2),
		id_location varchar(10)
	);'
];
foreach ($cmd_dvoucher as $r) {
	$connec->exec($r);
}


// ALTER TABLE pos_dsales
// ADD COLUMN voucher_amount numeric DEFAULT 0,
// ADD COLUMN voucher_code varchar(30);

$cmd_alter_dsales_voucher = [
	'ALTER TABLE pos_dsales ADD COLUMN IF NOT EXISTS voucher_amount numeric DEFAULT 0;',
	'ALTER TABLE pos_dsales ADD COLUMN IF NOT EXISTS voucher_code varchar(30);',
	'ALTER TABLE pos_dsales ADD COLUMN IF NOT EXISTS voucher_description varchar(125);'

];

foreach ($cmd_alter_dsales_voucher as $r) {
	$connec->exec($r);
}

$cmd_alter_dcashierbalance_voucher = [
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS vouchercashamount numeric NULL DEFAULT 0;',
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS voucherdebitamount numeric NULL DEFAULT 0;',
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS vouchercreditamount numeric NULL DEFAULT 0;',
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS voucheramount numeric NULL DEFAULT 0;'
];

foreach ($cmd_alter_dcashierbalance_voucher as $r) {
	$connec->exec($r);
}

//untuk pos_dshopsales juga
$cmd_alter_dshopsales_voucher = [
	'ALTER TABLE pos_dshopsales ADD COLUMN IF NOT EXISTS vouchercashamount numeric NULL DEFAULT 0;',
	'ALTER TABLE pos_dshopsales ADD COLUMN IF NOT EXISTS voucherdebitamount numeric NULL DEFAULT 0;',
	'ALTER TABLE pos_dshopsales ADD COLUMN IF NOT EXISTS vouchercreditamount numeric NULL DEFAULT 0;',
	'ALTER TABLE pos_dshopsales ADD COLUMN IF NOT EXISTS voucheramount numeric NULL DEFAULT 0;'
];

foreach ($cmd_alter_dshopsales_voucher as $r) {
	$connec->exec($r);
}


//alter table m_pi add column weight numeric
$cmd_alter_noncash = ['ALTER TABLE pos_dcashiernoncash
ADD COLUMN IF NOT EXISTS voucheramount numeric NULL DEFAULT 0;
'
];

foreach ($cmd_alter_noncash as $r) {
	$connec->exec($r);
}


// ALTER TABLE public.pos_dvoucher ADD status_intransit varchar(2) NULL;

// ALTER TABLE public.pos_dvoucher ADD id_location varchar(10) NULL;

$cmd_alter_pos_dvoucher = [
	'ALTER TABLE public.pos_dvoucher ADD COLUMN IF NOT EXISTS status_intransit varchar(2) NULL;',
	'ALTER TABLE public.pos_dvoucher ADD COLUMN IF NOT EXISTS id_location varchar(10) NULL;',
	'alter table pos_dshopsalesnoncash add voucheramount numeric default 0'
];

foreach ($cmd_alter_pos_dvoucher as $r) {
	$connec->exec($r);
}



// ALTER TABLE pos_dcashierbalance add notes text;
$cmd_alter_notes = [
	'ALTER TABLE pos_dcashierbalance ADD COLUMN IF NOT EXISTS notes text;'
];

foreach ($cmd_alter_notes as $r) {
	$connec->exec($r);
}


//indexing voucher_code di pos_dsales dan pos_dvoucher
$indexing_voucher_code = [
	'CREATE INDEX IF NOT EXISTS idx_pos_dsales_voucher_code ON pos_dsales(voucher_code);',
	'CREATE INDEX IF NOT EXISTS idx_pos_dvoucher_voucher_code ON pos_dvoucher(voucher_code);'
];

foreach ($indexing_voucher_code as $r) {
	$connec->exec($r);
}


//create table isinya data sku/barcode, price, diskon, insertdate, id_location

$cmd_price_audit = [
	'CREATE TABLE IF NOT EXISTS price_audit (
		price_audit_key varchar(32) PRIMARY KEY DEFAULT get_uuid(),
		sku varchar(50),
		price numeric,
		discount numeric,
		insertdate timestamp,
		id_location varchar(10),
		scanfrom varchar(20)
	);'
];

foreach ($cmd_price_audit as $r) {
	$connec->exec($r);
}

//alter add column status_intransit di table price_audit
$cmd_alter_price_audit = [
	'ALTER TABLE price_audit ADD COLUMN IF NOT EXISTS status_intransit varchar(2);'
];
foreach ($cmd_alter_price_audit as $r) {
	$connec->exec($r);
}



// -- Tabel log transaksi POS Mobile
// CREATE TABLE IF NOT EXISTS pos_mobile_transaction_log (
//     id SERIAL PRIMARY KEY,
//     billno VARCHAR(50) NOT NULL,
//     amount DECIMAL(20,2) DEFAULT 0,
//     payment_method VARCHAR(20) DEFAULT 'CASH',
//     cashier_name VARCHAR(100),
//     transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//     status VARCHAR(20) DEFAULT 'SUCCESS'
// );

// -- Index
// CREATE INDEX idx_pos_mobile_log_billno ON pos_mobile_transaction_log(billno);
// CREATE INDEX idx_pos_mobile_log_date ON pos_mobile_transaction_log(transaction_date);

$cmd_mobile_transaction_log = [
	'CREATE TABLE IF NOT EXISTS pos_mobile_transaction_log (
		id SERIAL PRIMARY KEY,
		billno VARCHAR(50) NOT NULL,
		amount DECIMAL(20,2) DEFAULT 0,
		payment_method VARCHAR(20) DEFAULT \'CASH\',
		cashier_name VARCHAR(100),
		transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
		status VARCHAR(20) DEFAULT \'SUCCESS\'
	);',
	'CREATE INDEX IF NOT EXISTS idx_pos_mobile_log_billno ON pos_mobile_transaction_log(billno);',
	'CREATE INDEX IF NOT EXISTS idx_pos_mobile_log_date ON pos_mobile_transaction_log(transaction_date);'
];

foreach ($cmd_mobile_transaction_log as $r) {
	$connec->exec($r);
}


//alter add column pos_dvoucher, nohp varchar(50);
$cmd_alter_pos_dvoucher_nohp = [
	'ALTER TABLE pos_dvoucher ADD COLUMN IF NOT EXISTS nohp varchar(50);'
];	
foreach ($cmd_alter_pos_dvoucher_nohp as $r) {
	$connec->exec($r);
}


// ALTER TABLE public.m_piline ADD updatedby varchar NULL;
$cmd_alter_m_piline = [
	'ALTER TABLE public.m_piline ADD COLUMN IF NOT EXISTS updatedby varchar NULL;',
	'ALTER TABLE public.m_piline ADD COLUMN IF NOT EXISTS updateddate timestamp NULL;'
];

foreach ($cmd_alter_m_piline as $r) {
	$connec->exec($r);
}



// ALTER TABLE public.inv_temp ADD user_import varchar NULL;
$cmd_alter_inv_temp = [
	'ALTER TABLE public.inv_temp ADD COLUMN IF NOT EXISTS user_import varchar NULL;',
	'ALTER TABLE public.inv_temp ADD COLUMN IF NOT EXISTS user_counting varchar NULL;'
];

foreach ($cmd_alter_inv_temp as $r) {
	$connec->exec($r);
}


$cmd_alter_m_piline_counting = [
	'ALTER TABLE public.m_piline ADD COLUMN IF NOT EXISTS imported_by varchar NULL;',
	'ALTER TABLE public.m_piline ADD COLUMN IF NOT EXISTS counting_by_1 varchar NULL;',
	'ALTER TABLE public.m_piline ADD COLUMN IF NOT EXISTS counting_by_2 varchar NULL;',
	'ALTER TABLE public.m_piline ADD COLUMN IF NOT EXISTS counting_by_3 varchar NULL;'
];

foreach ($cmd_alter_m_piline_counting as $r) {
	$connec->exec($r);
}

$cmd_alter_ad_morg = [
	'ALTER TABLE public.ad_morg ADD COLUMN IF NOT EXISTS max_kode_undian int4 NULL DEFAULT 5;'
];

foreach ($cmd_alter_ad_morg as $r) {
	$connec->exec($r);
}

$cmd_alter_ad_morg = [
	'ALTER TABLE public.ad_morg ADD COLUMN IF NOT EXISTS max_kode_undian int4 NULL DEFAULT 5;'
];

foreach ($cmd_alter_ad_morg as $r) {
	$connec->exec($r);
}


// ALTER TABLE public.pos_dsales ADD kode_undian varchar(10) NULL;
$cmd_alter_pos_dsales_undian = [
	'ALTER TABLE public.pos_dsales ADD COLUMN IF NOT EXISTS kode_undian varchar(10) NULL;'
];

foreach ($cmd_alter_pos_dsales_undian as $r) {
	$connec->exec($r);
}

//ALTER TABLE pos_dsales ADD COLUMN manualnote VARCHAR(500);
$cmd_alter_pos_dsales_manualnote = [
	'ALTER TABLE pos_dsales ADD COLUMN IF NOT EXISTS manualnote VARCHAR(500);'
];

foreach ($cmd_alter_pos_dsales_manualnote as $r) {
	$connec->exec($r);
}

// ALTER TABLE public.pos_mproductdiscountmurah ADD cat_exclude varchar(25) NULL;
$cmd_alter_pos_mproductdiscountmurah = [
	'ALTER TABLE public.pos_mproductdiscountmurah ADD COLUMN IF NOT EXISTS cat_exclude varchar(125) NULL;'
];

foreach ($cmd_alter_pos_mproductdiscountmurah as $r) {
	$connec->exec($r);
}

// ALTER TABLE public.pos_mproductdiscountmurah ADD max_kelipatan varchar NULL DEFAULT 1;
$cmd_alter_pos_mproductdiscountmurah_kelipatan = [
	'ALTER TABLE public.pos_mproductdiscountmurah ADD COLUMN IF NOT EXISTS max_kelipatan varchar NULL DEFAULT 1;'
];

foreach ($cmd_alter_pos_mproductdiscountmurah_kelipatan as $r) {
	$connec->exec($r);
}

// ALTER TABLE public.ad_morg
// ALTER COLUMN note1 TYPE varchar(255);
$cmd_alter_ad_morg_note1 = [
	'ALTER TABLE public.ad_morg ALTER COLUMN note1 TYPE varchar(255);',
	//note3 jadi text
	'ALTER TABLE public.ad_morg ALTER COLUMN note3 TYPE text;',
	'ALTER TABLE public.ad_morg ALTER COLUMN note2 TYPE text;'

];

foreach ($cmd_alter_ad_morg_note1 as $r) {
	$connec->exec($r);
}


$cmd_alter_qty_outstanding = ['ALTER TABLE m_piline ADD COLUMN IF NOT EXISTS qty_outstanding int default 0;'];

foreach ($cmd_alter_qty_outstanding as $r) {
	$connec->exec($r);
}


// CREATE TABLE pos_settlement (
//     pos_settlement_key VARCHAR(40) PRIMARY KEY,
//     pos_dcashierbalance_key VARCHAR(40),
//     pos_medc_key VARCHAR(40),
//     amount DECIMAL(15,2)
// );

// -- Tambahkan index untuk performance
// CREATE INDEX idx_settlement_dcashier ON pos_settlement(pos_dcashierbalance_key);
// CREATE INDEX idx_settlement_medc ON pos_settlement(pos_medc_key);

$cmd_create_pos_settlement = [
	'CREATE TABLE IF NOT EXISTS pos_settlement (
		pos_settlement_key VARCHAR(40) PRIMARY KEY,
		pos_dshopsales_key VARCHAR(40),
		pos_medc_key VARCHAR(40),
		amount DECIMAL(15,2),
		tanggal timestamp NULL
	);',
	'CREATE INDEX IF NOT EXISTS idx_settlement_dshopsales ON pos_settlement(pos_dshopsales_key);',
	'CREATE INDEX IF NOT EXISTS idx_settlement_medc ON pos_settlement(pos_medc_key);',
	'ALTER TABLE pos_settlement ADD COLUMN IF NOT EXISTS pos_dshopsales_key varchar(40) NULL;',
	//add salesdate dateonly
	'ALTER TABLE pos_settlement ADD COLUMN IF NOT EXISTS salesdate date NULL;',
	//add column status_intransit default 0
	'ALTER TABLE pos_settlement ADD COLUMN IF NOT EXISTS status_intransit varchar(2) NULL DEFAULT \'0\';'
];


foreach ($cmd_create_pos_settlement as $r) {
	$connec->exec($r);
}



// 'ALTER TABLE public.m_piline ADD COLUMN qty_outstanding TYPE int default 0;',




// ============================================================
// INDEXING UNTUK OPTIMASI PERFORMANCE
// ============================================================

$indexing_additional = [
    // Index untuk pos_dtempsalesline (tabel transaksi sementara)
    'CREATE INDEX IF NOT EXISTS idx_pos_dtempsalesline_billno ON pos_dtempsalesline(billno);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dtempsalesline_sku ON pos_dtempsalesline(sku);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dtempsalesline_billno_sku ON pos_dtempsalesline(billno, sku);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dtempsalesline_cashier_status ON pos_dtempsalesline(pos_mcashier_key, status);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dtempsalesline_user ON pos_dtempsalesline(ad_muser_key);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dtempsalesline_sku_left3 ON pos_dtempsalesline(LEFT(sku, 3));',
    
    // Index untuk pos_dsalesline (tabel sales line)
    'CREATE INDEX IF NOT EXISTS idx_pos_dsalesline_billno ON pos_dsalesline(billno);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dsalesline_sku ON pos_dsalesline(sku);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dsalesline_billno_sku ON pos_dsalesline(billno, sku);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dsalesline_insertdate_sku ON pos_dsalesline(insertdate, sku);',
    
    // Index untuk pos_dsales (header sales)
    'CREATE INDEX IF NOT EXISTS idx_pos_dsales_billno ON pos_dsales(billno);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dsales_billcode ON pos_dsales(billcode);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dsales_ad_morg_key ON pos_dsales(ad_morg_key);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dsales_voucher_code ON pos_dsales(voucher_code);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dsales_cashierbalance ON pos_dsales(pos_dcashierbalance_key);',
    
    // Index untuk pos_mproduct (master product)
    'CREATE INDEX IF NOT EXISTS idx_pos_mproduct_sku ON pos_mproduct(sku);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproduct_sku_stock ON pos_mproduct(sku, stockqty);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproduct_tag ON pos_mproduct(tag);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproduct_idcat ON pos_mproduct(idcat);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproduct_idsubcat ON pos_mproduct(idsubcat);',
    
    // Index untuk pos_mproductdiscount (diskon reguler)
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscount_sku_date ON pos_mproductdiscount(sku, fromdate, todate);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscount_name_sku_date ON pos_mproductdiscount(discountname, sku, fromdate, todate);',
    
    // Index untuk pos_mproductdiscountmurah (tebus murah)
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscountmurah_sku_date ON pos_mproductdiscountmurah(sku, fromdate, todate);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscountmurah_limit ON pos_mproductdiscountmurah(limitamount, max_kelipatan);',
    
    // Index untuk pos_mproductdiscountgrosir_new (grosir)
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscountgrosir_sku_date ON pos_mproductdiscountgrosir_new(sku, fromdate, todate);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscountgrosir_minbuy ON pos_mproductdiscountgrosir_new(minbuy DESC);',
    
    // Index untuk pos_mproductdiscount_bundling (bundling)
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscount_bundling_sku ON pos_mproductdiscount_bundling(sku);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscount_bundling_discountname ON pos_mproductdiscount_bundling(discountname);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscount_bundling_date ON pos_mproductdiscount_bundling(fromdate, todate);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscount_bundling_key ON pos_mproductdiscount_bundling(pos_mproductdiscount_key);',
    
    // Index untuk pos_mproductdiscount_bundling_header
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscount_bundling_header_code ON pos_mproductdiscount_bundling_header(bundling_code);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductdiscount_bundling_header_key ON pos_mproductdiscount_bundling_header(pos_mproductdiscount_key);',
    
    // Index untuk pos_mproductbuyget (buy & get)
    'CREATE INDEX IF NOT EXISTS idx_pos_mproductbuyget_sku_date ON pos_mproductbuyget(skubuy, fromdate, todate);',
    
    // Index untuk pos_dtempbuyget (temp buy & get)
    'CREATE INDEX IF NOT EXISTS idx_pos_dtempbuyget_billno_sku ON pos_dtempbuyget(billno, skuget);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dtempbuyget_status ON pos_dtempbuyget(status);',
    
    // Index untuk pos_mmember (member)
    'CREATE INDEX IF NOT EXISTS idx_pos_mmember_id_card_nohp ON pos_mmember(memberid, membercardno, nohp);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mmember_birthday ON pos_mmember(dateofbirth);',
    
    // Index untuk pos_dcashierbalance (cashier balance)
    'CREATE INDEX IF NOT EXISTS idx_pos_dcashierbalance_user_date ON pos_dcashierbalance(ad_muser_key, startdate);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dcashierbalance_org ON pos_dcashierbalance(ad_morg_key);',
    
    // Index untuk pos_dshopsales (shop sales)
    'CREATE INDEX IF NOT EXISTS idx_pos_dshopsales_date ON pos_dshopsales(salesdate);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dshopsales_org ON pos_dshopsales(ad_morg_key);',
    
    // Index untuk pos_dvoucher (voucher)
    'CREATE INDEX IF NOT EXISTS idx_pos_dvoucher_code ON pos_dvoucher(voucher_code);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dvoucher_member ON pos_dvoucher(membercard);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dvoucher_status ON pos_dvoucher(status);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dvoucher_valid_date ON pos_dvoucher(valid_from, valid_until);',
    
    // Index untuk m_pi (stock opname header)
    'CREATE INDEX IF NOT EXISTS idx_m_pi_name ON m_pi(name);',
    'CREATE INDEX IF NOT EXISTS idx_m_pi_key ON m_pi(m_pi_key);',
    'CREATE INDEX IF NOT EXISTS idx_m_pi_status ON m_pi(status);',
    
    // Index untuk m_piline (stock opname line)
    'CREATE INDEX IF NOT EXISTS idx_m_piline_m_pi_key ON m_piline(m_pi_key);',
    'CREATE INDEX IF NOT EXISTS idx_m_piline_sku ON m_piline(sku);',
    'CREATE INDEX IF NOT EXISTS idx_m_piline_insertdate ON m_piline(insertdate);',
    'CREATE INDEX IF NOT EXISTS idx_m_piline_barcode ON m_piline(barcode);',
    
    // Index untuk m_pi_sales
    'CREATE INDEX IF NOT EXISTS idx_m_pi_sales_tanggal ON m_pi_sales(tanggal);',
    
    // Index untuk inv_temp
    'CREATE INDEX IF NOT EXISTS idx_inv_temp_sku ON inv_temp(sku);',
    'CREATE INDEX IF NOT EXISTS idx_inv_temp_tanggal ON inv_temp(tanggal);',
    
    // Index untuk inv_temp_nasional
    'CREATE INDEX IF NOT EXISTS idx_inv_temp_nasional_sku ON inv_temp_nasional(sku);',
    'CREATE INDEX IF NOT EXISTS idx_inv_temp_nasional_tanggal ON inv_temp_nasional(tanggal);',
    
    // Index untuk m_grab_sku
    'CREATE INDEX IF NOT EXISTS idx_m_grab_sku_sku ON m_grab_sku(sku);',
    
    // Index untuk m_pi_users
    'CREATE INDEX IF NOT EXISTS idx_m_pi_users_userid ON m_pi_users(userid);',
    'CREATE INDEX IF NOT EXISTS idx_m_pi_users_ad_org ON m_pi_users(ad_org_id);',
    
    // Index untuk cash_in
    'CREATE INDEX IF NOT EXISTS idx_cash_in_org ON cash_in(org_key);',
    'CREATE INDEX IF NOT EXISTS idx_cash_in_user ON cash_in(userid);',
    'CREATE INDEX IF NOT EXISTS idx_cash_in_date ON cash_in(insertdate);',
    
    // Index untuk pos_settlement
    'CREATE INDEX IF NOT EXISTS idx_pos_settlement_dshopsales ON pos_settlement(pos_dshopsales_key);',
    'CREATE INDEX IF NOT EXISTS idx_pos_settlement_medc ON pos_settlement(pos_medc_key);',
    
    // Index untuk pos_medc
    'CREATE INDEX IF NOT EXISTS idx_pos_medc_jenis ON pos_medc(jenis);',
    
    // Index untuk pos_mcombo_promo
    'CREATE INDEX IF NOT EXISTS idx_pos_mcombo_promo_header_date ON pos_mcombo_promo_header(fromdate, todate);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mcombo_promo_detail_header ON pos_mcombo_promo_detail(pos_mcombo_promo_header_key);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mcombo_promo_detail_sku ON pos_mcombo_promo_detail(sku);',
    
    // Index untuk price_tag
    'CREATE INDEX IF NOT EXISTS idx_price_tag_header_number ON price_tag_headers(header_number);',
    'CREATE INDEX IF NOT EXISTS idx_price_tag_items_header_id ON price_tag_items(header_id);',
    'CREATE INDEX IF NOT EXISTS idx_price_tag_items_sku ON price_tag_items(sku);',
    
    // Index untuk pos_mobile_transaction_log
    'CREATE INDEX IF NOT EXISTS idx_pos_mobile_log_billno ON pos_mobile_transaction_log(billno);',
    'CREATE INDEX IF NOT EXISTS idx_pos_mobile_log_date ON pos_mobile_transaction_log(transaction_date);',
    
    // Index untuk pos_dsales_ppob
    'CREATE INDEX IF NOT EXISTS idx_pos_dsales_ppob_billno ON pos_dsales_ppob(billno);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dsales_ppob_org ON pos_dsales_ppob(ad_morg_key);',
    'CREATE INDEX IF NOT EXISTS idx_pos_dsales_ppob_trxid ON pos_dsales_ppob(trxid);',
];

// Jalankan semua index dengan pengecekan IF NOT EXISTS
foreach ($indexing_additional as $r) {
    try {
        $connec->exec($r);
    } catch (PDOException $e) {
        // Log error jika index gagal dibuat
        error_log("Index creation failed: " . $r . " - " . $e->getMessage());
    }
}



//add column urutan di pos_medc
$cmd_alter_pos_medc_urutan = [
	'ALTER TABLE public.pos_medc ADD COLUMN IF NOT EXISTS urutan int4 NULL DEFAULT 0;'
];

foreach ($cmd_alter_pos_medc_urutan as $r) {
	$connec->exec($r);
}

// CREATE TABLE pos_dshopsales_variant_reason (
//     pos_dshopsales_variant_reason_key BIGSERIAL PRIMARY KEY,

//     pos_dshopsales_key VARCHAR(100) NOT NULL,

//     reason_id INTEGER NOT NULL,

//     reason_name VARCHAR(255) NOT NULL,

//     total_variant NUMERIC(18,2) DEFAULT 0,

//     createdate TIMESTAMP DEFAULT NOW(),

//     createby VARCHAR(100)
// );


$cmd_create_pos_dshopsales_variant_reason = [
	'CREATE TABLE IF NOT EXISTS pos_dshopsales_variant_reason (
		pos_dshopsales_variant_reason_key BIGSERIAL PRIMARY KEY,
		pos_dshopsales_key VARCHAR(100) NOT NULL,
		sales_date DATE NOT NULL,
		total_variant NUMERIC(18,2) NOT NULL DEFAULT 0,
		reason_id INTEGER NOT NULL,
		reason_name VARCHAR(255) NOT NULL,
		createby VARCHAR(100),
		createdate TIMESTAMP DEFAULT NOW()
	);',
	'CREATE INDEX IF NOT EXISTS idx_dshopsales_variant_reason_date
	ON pos_dshopsales_variant_reason (sales_date);',
	'CREATE INDEX IF NOT EXISTS idx_dshopsales_variant_reason_key
	ON pos_dshopsales_variant_reason (pos_dshopsales_key);'
];

foreach ($cmd_create_pos_dshopsales_variant_reason as $r) {
	$connec->exec($r);
}


//alter table ubah tipe data pos_dshopsales_variant_reason_key ke varchar(40)

$cmd_alter_pos_dshopsales_variant_reason_key = [
	'ALTER TABLE pos_dshopsales_variant_reason 
	ALTER COLUMN pos_dshopsales_variant_reason_key TYPE varchar(40);'
];

foreach ($cmd_alter_pos_dshopsales_variant_reason_key as $r) {
	$connec->exec($r);
}


//tambah field status_intransit default null di pos_dshopsales_variant_reason
$cmd_alter_pos_dshopsales_variant_reason_status_intransit = [
	'ALTER TABLE pos_dshopsales_variant_reason 
	ADD COLUMN IF NOT EXISTS status_intransit varchar(2) NULL;'
];

foreach ($cmd_alter_pos_dshopsales_variant_reason_status_intransit as $r) {
	$connec->exec($r);
}

// CREATE TABLE public.pos_transaksi_limit (
// 	pos_transaksi_limit_key uuid DEFAULT uuid_generate_v4() NOT NULL,
// 	ad_org_id varchar(50) NULL,
// 	headername varchar(30) NULL,
// 	insertdate timestamp NULL,
// 	insertby varchar(50) NULL,
// 	sku varchar(100) NULL,
// 	max_per_struk int4 NULL,
// 	fromdate date NULL,
// 	todate date NULL,
// 	CONSTRAINT pos_transaksi_limit_pkey PRIMARY KEY (pos_transaksi_limit_key)
// );

// CREATE INDEX pos_transaksi_limit_ad_org_id_idx ON public.pos_transaksi_limit USING btree (ad_org_id);
// CREATE INDEX pos_transaksi_limit_fromdate_idx ON public.pos_transaksi_limit USING btree (fromdate);
// CREATE INDEX pos_transaksi_limit_sku_idx ON public.pos_transaksi_limit USING btree (sku);
// CREATE INDEX pos_transaksi_limit_todate_idx ON public.pos_transaksi_limit USING btree (todate);

$create_pos_transaksi_limit = [
	'CREATE TABLE IF NOT EXISTS pos_transaksi_limit (
		pos_transaksi_limit_key uuid DEFAULT uuid_generate_v4() NOT NULL,
		ad_org_id varchar(50) NULL,
		headername varchar(30) NULL,
		insertdate timestamp NULL,
		insertby varchar(50) NULL,
		sku varchar(100) NULL,
		max_per_struk int4 NULL,
		fromdate date NULL,
		todate date NULL,
		CONSTRAINT pos_transaksi_limit_pkey PRIMARY KEY (pos_transaksi_limit_key)
	);',
	'CREATE INDEX IF NOT EXISTS pos_transaksi_limit_ad_org_id_idx ON pos_transaksi_limit (ad_org_id);',
	'CREATE INDEX IF NOT EXISTS pos_transaksi_limit_fromdate_idx ON pos_transaksi_limit (fromdate);',
	'CREATE INDEX IF NOT EXISTS pos_transaksi_limit_sku_idx ON pos_transaksi_limit (sku);',
	'CREATE INDEX IF NOT EXISTS pos_transaksi_limit_todate_idx ON pos_transaksi_limit (todate);'
];

foreach ($create_pos_transaksi_limit as $r) {
	$connec->exec($r);
}




$cmd_alter_pos_dshopsalesnoncash_status_intransit = [
	'ALTER TABLE pos_dshopsalesnoncash 
	ADD COLUMN IF NOT EXISTS status_intransit varchar(2) NULL;'
];

foreach ($cmd_alter_pos_dshopsalesnoncash_status_intransit as $r) {
	$connec->exec($r);
}


// ALTER TABLE pos_settlement
// ADD CONSTRAINT uniq_settlement
// UNIQUE (pos_dshopsales_key, pos_medc_key);
$cmd_alter_pos_settlement_unique = [
	'ALTER TABLE pos_settlement 
	ADD CONSTRAINT IF NOT EXISTS uniq_settlement
	UNIQUE (pos_dshopsales_key, pos_medc_key);'
];

foreach ($cmd_alter_pos_settlement_unique as $r) {
	$connec->exec($r);
}

$create_m_piline_change = [
	'CREATE TABLE IF NOT EXISTS m_piline_change (
		m_piline_change_key varchar(40) NOT NULL,
		m_piline_key varchar(40) NOT NULL,
		sku varchar(20) NULL,
		ad_org_id varchar(10) NULL,
		insertby varchar(100) NULL,
		qtybefore int NULL,
		qtyafter int NULL,
		updateddate timestamp NULL,
		status_intransit varchar(2) NULL,
		CONSTRAINT m_piline_change_pkey PRIMARY KEY (m_piline_change_key)
	);','CREATE INDEX IF NOT EXISTS idx_m_piline_change_m_piline_key ON m_piline_change (m_piline_key);'
];

foreach ($create_m_piline_change as $r) {
	$connec->exec($r);
}



// CREATE TABLE public.in_target_pola_perjam (
//     id          BIGSERIAL PRIMARY KEY,
//     jam         VARCHAR(50)   NOT NULL,
//     sales_date  DATE          NOT NULL,
//     realisasi   NUMERIC(18,2) NOT NULL DEFAULT 0,
//     is_sync     SMALLINT      NOT NULL DEFAULT 0,
//     sync_at     TIMESTAMP     NULL,
//     isactived   SMALLINT      NOT NULL DEFAULT 1,
//     created_at  TIMESTAMP     NOT NULL DEFAULT NOW(),
//     updated_at  TIMESTAMP     NOT NULL DEFAULT NOW()
// );

// CREATE UNIQUE INDEX uq_tpp_jam_date
//     ON public.in_target_pola_perjam (jam, sales_date);

// CREATE INDEX idx_tpp_salesdate
//     ON public.in_target_pola_perjam (sales_date);

// CREATE INDEX idx_tpp_unsync
//     ON public.in_target_pola_perjam (is_sync)
//     WHERE is_sync = 0;

$create_in_target_pola_perjam = [
	'CREATE TABLE IF NOT EXISTS in_target_pola_perjam (
		id            VARCHAR(50)   NOT NULL,
		jam           VARCHAR(50)   NOT NULL,
		sales_date    DATE          NOT NULL,
		realisasi     NUMERIC(18,2) NOT NULL DEFAULT 0,
		is_sync       SMALLINT      NOT NULL DEFAULT 0,
		sync_at       TIMESTAMP     NULL,
		isactived     SMALLINT      NOT NULL DEFAULT 1,
		created_at    TIMESTAMP     NOT NULL DEFAULT NOW(),
		updated_at    TIMESTAMP     NOT NULL DEFAULT NOW(),
		CONSTRAINT in_target_pola_perjam_pkey PRIMARY KEY (id)
	);',
	'CREATE UNIQUE INDEX IF NOT EXISTS uq_tpp_jam_date
		ON in_target_pola_perjam (jam, sales_date);',
	'CREATE INDEX IF NOT EXISTS idx_tpp_salesdate
		ON in_target_pola_perjam (sales_date);',
	'CREATE INDEX IF NOT EXISTS idx_tpp_unsync
		ON in_target_pola_perjam (is_sync)
		WHERE is_sync = 0;'
];

foreach ($create_in_target_pola_perjam as $r) {
	$connec->exec($r);
}



$log_print_negatif = [
	'CREATE TABLE IF NOT EXISTS log_print_negatif (
		id            VARCHAR(50)   NOT NULL,
		sales_date    DATE          NOT NULL default CURRENT_DATE,
		created_at    TIMESTAMP     NOT NULL DEFAULT NOW(),
		CONSTRAINT log_print_negatif_pkey PRIMARY KEY (id)
	);'
];

foreach ($log_print_negatif as $r) {
	$connec->exec($r);
}	

//save list items nya 
$table_list_items = [
	'CREATE TABLE IF NOT EXISTS list_items_negatif (
		id            VARCHAR(50)   NOT NULL,
		sku           VARCHAR(50)   NOT NULL,
		item_name     VARCHAR(255)  NOT NULL,
		stock         INT           NOT NULL DEFAULT 0,
		created_at    TIMESTAMP     NOT NULL DEFAULT NOW(),
		updated_at    TIMESTAMP     NOT NULL DEFAULT NOW(),
		status_intransit varchar(2),
		CONSTRAINT list_items_negatif_pkey PRIMARY KEY (id)
	);'
];

foreach ($table_list_items as $r) {
	$connec->exec($r);
}



$create_pos_promo_print_log = [
	'CREATE TABLE IF NOT EXISTS pos_promo_print_log (
	    pos_promo_print_log_key BIGSERIAL PRIMARY KEY,
	    idstore VARCHAR(32) NOT NULL,
	    print_date DATE NOT NULL DEFAULT CURRENT_DATE,
	    cashierid VARCHAR(50),
	    sku_list TEXT,
	    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

	    CONSTRAINT uq_promo_print_store_date
	        UNIQUE (idstore, print_date)
	);'
];

foreach ($create_pos_promo_print_log as $r) {
	$connec->exec($r);
}


$create_pos_reguler_print_log = [
	'CREATE TABLE IF NOT EXISTS pos_reguler_print_log (
	    pos_reguler_print_log_key BIGSERIAL PRIMARY KEY,
	    idstore VARCHAR(32) NOT NULL,
	    print_date DATE NOT NULL DEFAULT CURRENT_DATE,
	    cashierid VARCHAR(50),
	    sku_list TEXT,
	    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

	    CONSTRAINT uq_reguler_print_store_date
	        UNIQUE (idstore, print_date)
	);'
];

foreach ($create_pos_reguler_print_log as $r) {
	$connec->exec($r);
}
	




$create_in_perubahan_harga = [
	'CREATE TABLE IF NOT EXISTS in_perubahan_harga (
		id varchar(36) NOT NULL,
		ns_id int4 NULL,
		sku varchar(36) NULL,
		price int8 NULL,
		tanggal date NULL,
		price_level varchar(40) NULL,
		jam varchar NULL,
		CONSTRAINT in_perubahan_harga_pkey PRIMARY KEY (id)
	);'
];

foreach ($create_in_perubahan_harga as $r) {
	$connec->exec($r);
}


$create_log_print_promo_berakhir = [
	'CREATE TABLE IF NOT EXISTS public.log_print_promo_berakhir (
	    id          BIGSERIAL PRIMARY KEY,
	    idstore     VARCHAR(50)  NOT NULL,
	    cashierid   VARCHAR(50),
	    sku_list    TEXT,
	    print_date  DATE         NOT NULL DEFAULT CURRENT_DATE,
	    insertdate  TIMESTAMP    NOT NULL DEFAULT NOW()
	);',
	'CREATE INDEX IF NOT EXISTS idx_log_print_promo_berakhir_store_date
	    ON public.log_print_promo_berakhir (idstore, print_date);'
];

foreach ($create_log_print_promo_berakhir as $r) {
	$connec->exec($r);
}


$create_pos_mchecklist_lpk = [
	'CREATE TABLE IF NOT EXISTS pos_mchecklist_lpk (
		id SERIAL PRIMARY KEY,
		kode VARCHAR(50) NOT NULL UNIQUE,
		kegiatan TEXT NOT NULL,
		urutan INT NOT NULL DEFAULT 0,
		is_active BOOLEAN NOT NULL DEFAULT TRUE,
		created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
	);'
];

foreach ($create_pos_mchecklist_lpk as $r) {
	$connec->exec($r);
}

// CREATE TABLE `pos_tchecklist_lpk_log` (
//   `id` INT(11) NOT NULL AUTO_INCREMENT,
//   `cashierid` VARCHAR(100) NOT NULL,
//   `salesdate` VARCHAR(50) NOT NULL,
//   `kode` VARCHAR(50) NOT NULL,
//   `kegiatan` TEXT NOT NULL,
//   `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
//   PRIMARY KEY (`id`)
// ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

$create_pos_tchecklist_lpk_log = [
	'CREATE TABLE IF NOT EXISTS pos_tchecklist_lpk_log (
		id SERIAL PRIMARY KEY,
		cashierid VARCHAR(100) NOT NULL,
		salesdate VARCHAR(50) NOT NULL,
		kode VARCHAR(50) NOT NULL,
		kegiatan TEXT NOT NULL,
		created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
	);'
];

foreach ($create_pos_tchecklist_lpk_log as $r) {
	$connec->exec($r);
}

?>

