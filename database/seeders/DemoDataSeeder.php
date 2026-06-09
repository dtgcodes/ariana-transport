<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('receipts')->truncate();
        DB::table('payments')->truncate();
        DB::table('invoices')->truncate();
        DB::table('auto_recovery_jobs')->truncate();
        DB::table('vehicle_transport_jobs')->truncate();
        DB::table('import_container_jobs')->truncate();
        DB::table('export_container_jobs')->truncate();
        DB::table('maintenance_records')->truncate();
        DB::table('fleet_vehicles')->truncate();
        DB::table('drivers')->truncate();
        DB::table('customers')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // --- CUSTOMERS (US companies) ---
        $customers = [
            ['code'=>'CUST-0001','name'=>'Global Import Solutions LLC','company'=>'Global Import Solutions LLC','mobile'=>'(310) 555-0101','email'=>'billing@globalimportsolutions.com','address'=>'1200 Harbor Blvd','city'=>'Los Angeles','state'=>'CA','zip'=>'90744','ein'=>'82-1234567','terms'=>'net_30','credit'=>50000],
            ['code'=>'CUST-0002','name'=>'Pacific Freight Logistics','company'=>'Pacific Freight Logistics Inc','mobile'=>'(562) 555-0202','email'=>'ap@pacificfreight.com','address'=>'3500 Pier C St','city'=>'Long Beach','state'=>'CA','zip'=>'90802','ein'=>'45-9876543','terms'=>'net_30','credit'=>75000],
            ['code'=>'CUST-0003','name'=>'Texas Cargo Brokers','company'=>'Texas Cargo Brokers LLC','mobile'=>'(713) 555-0303','email'=>'info@texascargo.com','address'=>'8800 Park Place Blvd','city'=>'Houston','state'=>'TX','zip'=>'77017','ein'=>'74-5551234','terms'=>'net_45','credit'=>100000],
            ['code'=>'CUST-0004','name'=>'Atlantic Container Services','company'=>'Atlantic Container Services Inc','mobile'=>'(908) 555-0404','email'=>'ops@atlanticcontainer.com','address'=>'200 Port Newark Rd','city'=>'Newark','state'=>'NJ','zip'=>'07114','ein'=>'22-3334455','terms'=>'net_60','credit'=>150000],
            ['code'=>'CUST-0005','name'=>'Savannah Trade & Transport','company'=>'Savannah Trade & Transport LLC','mobile'=>'(912) 555-0505','email'=>'billing@savannahtrade.com','address'=>'150 Ocean Terminal Blvd','city'=>'Savannah','state'=>'GA','zip'=>'31401','ein'=>'58-7891234','terms'=>'net_30','credit'=>60000],
            ['code'=>'CUST-0006','name'=>'Northwest Shipping Partners','company'=>'Northwest Shipping Partners LLC','mobile'=>'(206) 555-0606','email'=>'finance@nwshipping.com','address'=>'2601 SW Spokane St','city'=>'Seattle','state'=>'WA','zip'=>'98134','ein'=>'91-2345678','terms'=>'net_30','credit'=>80000],
            ['code'=>'CUST-0007','name'=>'Mike Donovan','company'=>'','mobile'=>'(305) 555-0707','email'=>'mdonovan@email.com','address'=>'1445 NW 21st St','city'=>'Miami','state'=>'FL','zip'=>'33142','ein'=>'','terms'=>'due_on_receipt','credit'=>10000],
            ['code'=>'CUST-0008','name'=>'Carolina Logistics Group','company'=>'Carolina Logistics Group Inc','mobile'=>'(843) 555-0808','email'=>'ar@carolinalogistics.com','address'=>'1500 Columbus St','city'=>'Charleston','state'=>'SC','zip'=>'29405','ein'=>'57-2345679','terms'=>'net_30','credit'=>45000],
            ['code'=>'CUST-0009','name'=>'Mid-Atlantic Freight Inc','company'=>'Mid-Atlantic Freight Inc','mobile'=>'(410) 555-0909','email'=>'payments@midatlanticfreight.com','address'=>'3500 Broening Hwy','city'=>'Baltimore','state'=>'MD','zip'=>'21224','ein'=>'52-1234567','terms'=>'net_60','credit'=>90000],
            ['code'=>'CUST-0010','name'=>'Jennifer Torres','company'=>'JT Import Export','mobile'=>'(757) 555-1010','email'=>'jtorres@jtimp.com','address'=>'4700 Hampton Blvd','city'=>'Norfolk','state'=>'VA','zip'=>'23508','ein'=>'54-9876543','terms'=>'net_30','credit'=>25000],
        ];
        foreach ($customers as $c) {
            DB::table('customers')->insert([
                'customer_code'=>$c['code'],'customer_name'=>$c['name'],'company_name'=>$c['company'],
                'mobile'=>$c['mobile'],'email'=>$c['email'],'address'=>$c['address'],
                'city'=>$c['city'],'state'=>$c['state'],'zip_code'=>$c['zip'],
                'ein_number'=>$c['ein'],'tax_exempt'=>0,'payment_terms'=>$c['terms'],'credit_limit'=>$c['credit'],
                'status'=>'active','created_at'=>now(),'updated_at'=>now(),
            ]);
        }

        // --- DRIVERS (CDL-compliant US drivers) ---
        $drivers = [
            ['name'=>'James Mitchell','mobile'=>'(310) 555-1101','address'=>'5500 Atlantic Ave, Los Angeles, CA 90058','state'=>'CA','cdl'=>'CA12345678','class'=>'A','exp'=>'2026-08-15','med'=>'2025-12-01','twic'=>'TW-CA-001234','twic_exp'=>'2027-03-01','dot_id'=>'DOT-001'],
            ['name'=>'Robert Hernandez','mobile'=>'(562) 555-1202','address'=>'800 E PCH, Long Beach, CA 90806','state'=>'CA','cdl'=>'CA87654321','class'=>'A','exp'=>'2025-11-30','med'=>'2026-06-01','twic'=>'TW-CA-005678','twic_exp'=>'2026-09-15','dot_id'=>'DOT-002'],
            ['name'=>'Carlos Martinez','mobile'=>'(713) 555-1303','address'=>'9200 Almeda Rd, Houston, TX 77054','state'=>'TX','cdl'=>'TX11223344','class'=>'A','exp'=>Carbon::now()->addDays(20)->format('Y-m-d'),'med'=>Carbon::now()->addDays(15)->format('Y-m-d'),'twic'=>'TW-TX-009012','twic_exp'=>'2028-01-01','dot_id'=>'DOT-003'],
            ['name'=>'David Washington','mobile'=>'(908) 555-1404','address'=>'350 Ferry St, Newark, NJ 07105','state'=>'NJ','cdl'=>'NJ55667788','class'=>'A','exp'=>'2027-05-01','med'=>'2026-10-15','twic'=>'TW-NJ-003456','twic_exp'=>'2026-12-31','dot_id'=>'DOT-004'],
            ['name'=>'Michael Johnson','mobile'=>'(912) 555-1505','address'=>'2200 Islands Hwy, Savannah, GA 31404','state'=>'GA','cdl'=>'GA99001122','class'=>'B','exp'=>Carbon::now()->subDays(10)->format('Y-m-d'),'med'=>Carbon::now()->subDays(5)->format('Y-m-d'),'twic'=>'TW-GA-007890','twic_exp'=>Carbon::now()->addDays(60)->format('Y-m-d'),'dot_id'=>'DOT-005'],
            ['name'=>'Kevin Lee','mobile'=>'(206) 555-1606','address'=>'1800 Airport Way S, Seattle, WA 98134','state'=>'WA','cdl'=>'WA33445566','class'=>'A','exp'=>'2028-02-28','med'=>'2027-07-01','twic'=>'TW-WA-002345','twic_exp'=>'2028-06-30','dot_id'=>'DOT-006'],
        ];
        foreach ($drivers as $d) {
            DB::table('drivers')->insert([
                'driver_name'=>$d['name'],'mobile'=>$d['mobile'],'address'=>$d['address'],'state'=>$d['state'],
                'license_number'=>$d['cdl'],'license_expiry'=>$d['exp'],'cdl_class'=>$d['class'],
                'medical_cert_expiry'=>$d['med'],'twic_card_number'=>$d['twic'],'twic_expiry'=>$d['twic_exp'],'dot_id'=>$d['dot_id'],
                'status'=>'active','created_at'=>now(),'updated_at'=>now(),
            ]);
        }

        // --- FLEET VEHICLES (US DOT compliant) ---
        $vehicles = [
            ['num'=>'VH-001','plate'=>'CA-TRK001','vin'=>'1XKWDB0X01N876543','usdot'=>'US-DOT-7654321','type'=>'Semi Truck / 18-Wheeler','state'=>'CA','make'=>'Kenworth','model'=>'T680','year'=>2021,'gvw'=>80000,'ins'=>'2026-12-31','reg'=>'2026-11-30','dot_ins'=>'2026-09-01','ifta'=>'2026-12-31','status'=>'active'],
            ['num'=>'VH-002','plate'=>'CA-TRK002','vin'=>'1FUJGLDR9CLBP8001','usdot'=>'US-DOT-7654322','type'=>'Semi Truck / 18-Wheeler','state'=>'CA','make'=>'Peterbilt','model'=>'389','year'=>2020,'gvw'=>80000,'ins'=>'2026-10-15','reg'=>'2026-10-15','dot_ins'=>Carbon::now()->addDays(25)->format('Y-m-d'),'ifta'=>'2026-12-31','status'=>'active'],
            ['num'=>'VH-003','plate'=>'TX-TRK003','vin'=>'3HSDJSPR4HN651902','usdot'=>'US-DOT-7654323','type'=>'Heavy Wrecker','state'=>'TX','make'=>'International','model'=>'HX620','year'=>2022,'gvw'=>66000,'ins'=>'2026-08-31','reg'=>'2026-08-31','dot_ins'=>'2026-12-01','ifta'=>'2026-12-31','status'=>'active'],
            ['num'=>'VH-004','plate'=>'NJ-TRK004','vin'=>'1FUJGBDV6DLBR1234','usdot'=>'US-DOT-7654324','type'=>'Tow Truck – Flatbed/Rollback','state'=>'NJ','make'=>'Ford','model'=>'F-750','year'=>2019,'gvw'=>33000,'ins'=>Carbon::now()->addDays(18)->format('Y-m-d'),'reg'=>'2026-07-31','dot_ins'=>'2026-09-15','ifta'=>null,'status'=>'active'],
            ['num'=>'VH-005','plate'=>'GA-TRK005','vin'=>'1NKWLP9X6FJ257419','usdot'=>'US-DOT-7654325','type'=>'Semi Truck / 18-Wheeler','state'=>'GA','make'=>'Freightliner','model'=>'Cascadia','year'=>2023,'gvw'=>80000,'ins'=>'2027-01-31','reg'=>'2027-01-31','dot_ins'=>'2027-01-01','ifta'=>'2026-12-31','status'=>'active'],
            ['num'=>'VH-006','plate'=>'WA-TRK006','vin'=>'3HAMGAAR6FL579823','usdot'=>'US-DOT-7654326','type'=>'Container Chassis','state'=>'WA','make'=>'Strick','model'=>'53ft Chassis','year'=>2018,'gvw'=>65000,'ins'=>'2026-09-30','reg'=>'2026-09-30','dot_ins'=>'2026-08-01','ifta'=>null,'status'=>'active'],
            ['num'=>'VH-007','plate'=>'CA-TRK007','vin'=>'1XKWDB0X01N000007','usdot'=>'US-DOT-7654327','type'=>'Tow Truck – Wheel Lift','state'=>'CA','make'=>'Dodge','model'=>'Ram 5500','year'=>2020,'gvw'=>19500,'ins'=>'2026-11-30','reg'=>'2026-11-30','dot_ins'=>'2026-10-15','ifta'=>null,'status'=>'maintenance'],
            ['num'=>'VH-008','plate'=>'FL-TRK008','vin'=>'1FUJGLDR9CLBP8008','usdot'=>'US-DOT-7654328','type'=>'Box Truck','state'=>'FL','make'=>'Mercedes-Benz','model'=>'Sprinter 3500','year'=>2022,'gvw'=>11030,'ins'=>'2027-03-31','reg'=>'2027-03-31','dot_ins'=>'2026-12-31','ifta'=>null,'status'=>'active'],
        ];
        foreach ($vehicles as $v) {
            DB::table('fleet_vehicles')->insert([
                'vehicle_number'=>$v['num'],'plate_number'=>$v['plate'],'vin'=>$v['vin'],
                'usdot_number'=>$v['usdot'],'vehicle_type'=>$v['type'],'state_registered'=>$v['state'],
                'make'=>$v['make'],'model'=>$v['model'],'year'=>$v['year'],'gross_vehicle_weight'=>$v['gvw'],
                'insurance_expiry'=>$v['ins'],'registration_expiry'=>$v['reg'],'dot_inspection_expiry'=>$v['dot_ins'],'ifta_sticker_expiry'=>$v['ifta'],
                'status'=>$v['status'],'created_at'=>now(),'updated_at'=>now(),
            ]);
        }

        // Maintenance records
        DB::table('maintenance_records')->insert([
            ['vehicle_id'=>7,'maintenance_type'=>'Engine Repair – Oil Leak','maintenance_date'=>'2026-05-20','cost'=>1850.00,'odometer'=>145000,'description'=>'Fixed crankshaft seal, full oil change','created_at'=>now(),'updated_at'=>now()],
            ['vehicle_id'=>1,'maintenance_type'=>'Annual DOT Inspection','maintenance_date'=>'2025-09-05','cost'=>350.00,'odometer'=>198000,'description'=>'Full DOT inspection, brake check, lights','created_at'=>now(),'updated_at'=>now()],
            ['vehicle_id'=>3,'maintenance_type'=>'Tire Replacement','maintenance_date'=>'2026-03-12','cost'=>2400.00,'odometer'=>210000,'description'=>'All 18 steer and drive tires replaced','created_at'=>now(),'updated_at'=>now()],
            ['vehicle_id'=>5,'maintenance_type'=>'Transmission Service','maintenance_date'=>'2026-04-28','cost'=>680.00,'odometer'=>75000,'description'=>'Transmission fluid flush and filter','created_at'=>now(),'updated_at'=>now()],
        ]);

        // --- EXPORT CONTAINER JOBS ---
        $expJobs = [
            ['num'=>'EXP-2026-0001','booking'=>'MAER-LA-778811','cust'=>1,'container'=>'MSCU1234567','seal'=>'SL-001','size'=>'40ft','shipper'=>'Global Import Solutions LLC','consignee'=>'Shenzhen Electronics Co','commodity'=>'Electronics','weight'=>38000,'aes'=>'X20260101123456','line'=>'Maersk','voyage'=>'V-001','chassis'=>'CH-LA-001','pol'=>'Los Angeles, CA (POLA)','pod'=>'Shenzhen, China','pick'=>'1200 Harbor Blvd, LA, CA','del'=>'POLA Terminal 5','cutoff'=>'2026-06-15','lfd'=>'2026-06-12','hazmat'=>0,'class'=>null,'driver'=>1,'vehicle'=>1,'charges'=>2500,'status'=>'closed'],
            ['num'=>'EXP-2026-0002','booking'=>'MSC-LB-882234','cust'=>2,'container'=>'TCNU9876543','seal'=>'SL-002','size'=>'40ft HC','shipper'=>'Pacific Freight Logistics Inc','consignee'=>'Guangzhou Auto Parts Ltd','commodity'=>'Auto Parts','weight'=>44000,'aes'=>'X20260601345678','line'=>'MSC','voyage'=>'V-002','chassis'=>'CH-LB-002','pol'=>'Long Beach, CA (POLB)','pod'=>'Guangzhou, China','pick'=>'3500 Pier C St, LB, CA','del'=>'POLB Pier T','cutoff'=>'2026-07-05','lfd'=>'2026-07-02','hazmat'=>0,'class'=>null,'driver'=>2,'vehicle'=>2,'charges'=>3200,'status'=>'in_transit'],
            ['num'=>'EXP-2026-0003','booking'=>'EVGR-HOU-334455','cust'=>3,'container'=>'EISU3344556','seal'=>'SL-003','size'=>'20ft','shipper'=>'Texas Cargo Brokers LLC','consignee'=>'Veracruz Trading SA','commodity'=>'Cotton Bales','weight'=>22000,'aes'=>'X20260602567890','line'=>'Evergreen','voyage'=>'V-003','chassis'=>'CH-HOU-003','pol'=>'Houston, TX (Barbours Cut)','pod'=>'Veracruz, Mexico','pick'=>'8800 Park Place Blvd, Houston','del'=>'Barbours Cut Terminal','cutoff'=>'2026-06-30','lfd'=>'2026-06-27','hazmat'=>0,'class'=>null,'driver'=>3,'vehicle'=>3,'charges'=>1800,'status'=>'delivered'],
            ['num'=>'EXP-2026-0004','booking'=>'HLAG-NJ-556677','cust'=>4,'container'=>'HLXU7788990','seal'=>'SL-004','size'=>'40ft','shipper'=>'Atlantic Container Services Inc','consignee'=>'Hamburg Import GmbH','commodity'=>'Pharmaceuticals','weight'=>15000,'aes'=>'X20260603789012','line'=>'Hapag-Lloyd','voyage'=>'V-004','chassis'=>'CH-NJ-004','pol'=>'New York / New Jersey (Port Newark)','pod'=>'Hamburg, Germany','pick'=>'200 Port Newark Rd, Newark NJ','del'=>'Port Newark Container Terminal','cutoff'=>'2026-07-10','lfd'=>'2026-07-07','hazmat'=>0,'class'=>null,'driver'=>4,'vehicle'=>4,'charges'=>2800,'status'=>'assigned'],
            ['num'=>'EXP-2026-0005','booking'=>'CMAC-SAV-667788','cust'=>5,'container'=>'CMAU5566778','seal'=>'SL-005','size'=>'40ft HC','shipper'=>'Savannah Trade & Transport LLC','consignee'=>'Lyon Industrial Supplies','commodity'=>'Paper Products','weight'=>41000,'aes'=>'X20260604901234','line'=>'CMA CGM','voyage'=>'V-005','chassis'=>'CH-SAV-005','pol'=>'Savannah, GA (GPA)','pod'=>'Le Havre, France','pick'=>'150 Ocean Terminal Blvd, Savannah','del'=>'GPA Mason Mega Rail Terminal','cutoff'=>'2026-07-20','lfd'=>'2026-07-17','hazmat'=>0,'class'=>null,'driver'=>5,'vehicle'=>5,'charges'=>3000,'status'=>'pending'],
            ['num'=>'EXP-2026-0006','booking'=>'ONE-SEA-778899','cust'=>6,'container'=>'ONEY9900112','seal'=>'SL-006','size'=>'40ft','shipper'=>'Northwest Shipping Partners LLC','consignee'=>'Tokyo Trading Corp','commodity'=>'Frozen Seafood','weight'=>36000,'aes'=>'X20260605234567','line'=>'ONE (Ocean Network Express)','voyage'=>'V-006','chassis'=>'CH-SEA-006','pol'=>'Seattle, WA','pod'=>'Tokyo, Japan','pick'=>'2601 SW Spokane St, Seattle','del'=>'Terminal 5','cutoff'=>'2026-07-01','lfd'=>'2026-06-28','hazmat'=>0,'class'=>null,'driver'=>6,'vehicle'=>5,'charges'=>2200,'status'=>'closed'],
            ['num'=>'EXP-2026-0007','booking'=>'ZIM-MIA-889900','cust'=>7,'container'=>'ZIMU1122334','seal'=>'SL-007','size'=>'20ft','shipper'=>'Mike Donovan','consignee'=>'Santo Domingo Import SA','commodity'=>'Chemical Solvents','weight'=>18000,'aes'=>'X20260606345678','line'=>'ZIM','voyage'=>'V-007','chassis'=>'CH-MIA-007','pol'=>'Miami, FL (PortMiami)','pod'=>'Santo Domingo, DR','pick'=>'1445 NW 21st St, Miami FL','del'=>'PortMiami Terminal C','cutoff'=>'2026-06-25','lfd'=>'2026-06-22','hazmat'=>1,'class'=>'3','driver'=>1,'vehicle'=>8,'charges'=>2600,'status'=>'delivered'],
        ];
        foreach ($expJobs as $e) {
            DB::table('export_container_jobs')->insert([
                'job_number'=>$e['num'],'booking_number'=>$e['booking'],'customer_id'=>$e['cust'],
                'container_number'=>$e['container'],'seal_number'=>$e['seal'],'container_size'=>$e['size'],
                'shipper_name'=>$e['shipper'],'consignee_name'=>$e['consignee'],'commodity'=>$e['commodity'],
                'weight_lbs'=>$e['weight'],'aes_itn'=>$e['aes'],'steamship_line'=>$e['line'],
                'voyage_number'=>$e['voyage'],'chassis_number'=>$e['chassis'],'port_of_loading'=>$e['pol'],
                'port_of_discharge'=>$e['pod'],'pickup_location'=>$e['pick'],'delivery_location'=>$e['del'],
                'cut_off_date'=>$e['cutoff'],'last_free_day'=>$e['lfd'],'hazmat'=>$e['hazmat'],'hazmat_class'=>$e['class'],
                'driver_id'=>$e['driver'],'vehicle_id'=>$e['vehicle'],'charges'=>$e['charges'],'status'=>$e['status'],
                'created_at'=>now(),'updated_at'=>now(),
            ]);
        }

        // --- IMPORT CONTAINER JOBS ---
        $impJobs = [
            ['num'=>'IMP-2026-0001','bl'=>'MAER-BL-AA112233','cbp'=>'CBP-LA-2026-00001','isf'=>'ISF-LA-001','cust'=>1,'container'=>'MSCU7654321','vessel'=>'Maersk Skarstind','port'=>'Los Angeles, CA (POLA)','terminal'=>'APM Terminals Pier 400','line'=>'Maersk','voyage'=>'023W','chassis'=>'MSTC-CH-001','shipper'=>'Shenzhen Electronics Co','consignee'=>'Global Import Solutions LLC','commodity'=>'Consumer Electronics','weight'=>37000,'arrival'=>'2026-06-05','delivery'=>'2026-06-08','empty_return'=>'2026-06-18','lfd'=>'2026-06-15','per_diem'=>null,'det_days'=>0,'det_charges'=>0,'dem_days'=>0,'dem_charges'=>0,'hazmat'=>0,'driver'=>1,'vehicle'=>1,'charges'=>1800,'status'=>'closed'],
            ['num'=>'IMP-2026-0002','bl'=>'MSC-BL-BB223344','cbp'=>'CBP-LB-2026-00002','isf'=>'ISF-LB-002','cust'=>2,'container'=>'TCNU1234567','vessel'=>'MSC Gülsün','port'=>'Long Beach, CA (POLB)','terminal'=>'LBCT (Long Beach Container Terminal)','line'=>'MSC','voyage'=>'047E','chassis'=>'MSTC-CH-002','shipper'=>'Shanghai Auto Components','consignee'=>'Pacific Freight Logistics Inc','commodity'=>'Automotive Parts','weight'=>43500,'arrival'=>'2026-06-10','delivery'=>'2026-06-13','empty_return'=>'2026-06-23','lfd'=>'2026-06-20','per_diem'=>'2026-06-21','det_days'=>3,'det_charges'=>450,'dem_days'=>0,'dem_charges'=>0,'hazmat'=>0,'driver'=>2,'vehicle'=>2,'charges'=>2200,'status'=>'delivered'],
            ['num'=>'IMP-2026-0003','bl'=>'EVGR-BL-CC334455','cbp'=>'CBP-HOU-2026-00003','isf'=>'ISF-HOU-003','cust'=>3,'container'=>'EISU9988776','vessel'=>'Ever Ace','port'=>'Houston, TX (Barbours Cut)','terminal'=>'Barbours Cut Terminal','line'=>'Evergreen','voyage'=>'033W','chassis'=>null,'shipper'=>'Taipei Machinery Export Co','consignee'=>'Texas Cargo Brokers LLC','commodity'=>'Industrial Machinery','weight'=>52000,'arrival'=>'2026-05-28','delivery'=>'2026-06-01','empty_return'=>'2026-06-11','lfd'=>'2026-06-08','per_diem'=>null,'det_days'=>0,'det_charges'=>0,'dem_days'=>0,'dem_charges'=>0,'hazmat'=>0,'driver'=>3,'vehicle'=>3,'charges'=>2600,'status'=>'closed'],
            ['num'=>'IMP-2026-0004','bl'=>'HLAG-BL-DD445566','cbp'=>'CBP-NJ-2026-00004','isf'=>'ISF-NJ-004','cust'=>4,'container'=>'HLXU2233445','vessel'=>'Yantian Express','port'=>'New York / New Jersey (Port Newark)','terminal'=>'Port Newark Container Terminal','line'=>'Hapag-Lloyd','voyage'=>'015E','chassis'=>'CSTK-CH-004','shipper'=>'Frankfurt Chemical AG','consignee'=>'Atlantic Container Services Inc','commodity'=>'Industrial Chemicals','weight'=>44800,'arrival'=>'2026-06-18','delivery'=>null,'empty_return'=>null,'lfd'=>'2026-06-25','per_diem'=>null,'det_days'=>0,'det_charges'=>0,'dem_days'=>0,'dem_charges'=>0,'hazmat'=>1,'driver'=>4,'vehicle'=>4,'charges'=>3200,'status'=>'assigned'],
            ['num'=>'IMP-2026-0005','bl'=>'CMAC-BL-EE556677','cbp'=>'CBP-SAV-2026-00005','isf'=>'ISF-SAV-005','cust'=>5,'container'=>'CMAU6677889','vessel'=>'CMA CGM Benjamin Franklin','port'=>'Savannah, GA (GPA)','terminal'=>'Garden City Terminal','line'=>'CMA CGM','voyage'=>'028W','chassis'=>'TLLU-CH-005','shipper'=>'Lyon Paper Mills SA','consignee'=>'Savannah Trade & Transport LLC','commodity'=>'Kraft Paper Rolls','weight'=>40200,'arrival'=>'2026-07-01','delivery'=>null,'empty_return'=>null,'lfd'=>'2026-07-08','per_diem'=>null,'det_days'=>0,'det_charges'=>0,'dem_days'=>0,'dem_charges'=>0,'hazmat'=>0,'driver'=>5,'vehicle'=>5,'charges'=>1900,'status'=>'pending'],
            ['num'=>'IMP-2026-0006','bl'=>'ONE-BL-FF667788','cbp'=>'CBP-SEA-2026-00006','isf'=>'ISF-SEA-006','cust'=>6,'container'=>'ONEY3344556','vessel'=>'MOL Triumph','port'=>'Seattle, WA','terminal'=>'Terminal 5 (T5)','line'=>'ONE (Ocean Network Express)','voyage'=>'041E','chassis'=>'TRAC-CH-006','shipper'=>'Osaka Electronics Manufacturing','consignee'=>'Northwest Shipping Partners LLC','commodity'=>'Computer Hardware','weight'=>29000,'arrival'=>'2026-06-22','delivery'=>'2026-06-25','empty_return'=>'2026-07-05','lfd'=>'2026-07-02','per_diem'=>null,'det_days'=>0,'det_charges'=>0,'dem_days'=>0,'dem_charges'=>0,'hazmat'=>0,'driver'=>6,'vehicle'=>6,'charges'=>2100,'status'=>'in_transit'],
        ];
        foreach ($impJobs as $i) {
            DB::table('import_container_jobs')->insert([
                'job_number'=>$i['num'],'bl_number'=>$i['bl'],'cbp_entry_number'=>$i['cbp'],'isf_number'=>$i['isf'],
                'customer_id'=>$i['cust'],'container_number'=>$i['container'],'vessel_name'=>$i['vessel'],
                'port_of_entry'=>$i['port'],'terminal_name'=>$i['terminal'],'steamship_line'=>$i['line'],
                'voyage_number'=>$i['voyage'],'chassis_number'=>$i['chassis'],'shipper_name'=>$i['shipper'],
                'consignee_name'=>$i['consignee'],'commodity'=>$i['commodity'],'weight_lbs'=>$i['weight'],
                'arrival_date'=>$i['arrival'],'delivery_date'=>$i['delivery'],'empty_return_date'=>$i['empty_return'],
                'last_free_day'=>$i['lfd'],'per_diem_start_date'=>$i['per_diem'],
                'detention_days'=>$i['det_days'],'detention_charges'=>$i['det_charges'],
                'demurrage_days'=>$i['dem_days'],'demurrage_charges'=>$i['dem_charges'],
                'hazmat'=>$i['hazmat'],'driver_id'=>$i['driver'],'vehicle_id'=>$i['vehicle'],
                'charges'=>$i['charges'],'status'=>$i['status'],'created_at'=>now(),'updated_at'=>now(),
            ]);
        }

        // --- VEHICLE TRANSPORT JOBS ---
        DB::table('vehicle_transport_jobs')->insert([
            ['job_number'=>'VT-2026-0001','customer_id'=>1,'vehicle_make'=>'BMW','vehicle_model'=>'740i','vehicle_year'=>'2023','registration_number'=>'CA 8ABC123','vin'=>'WBA7F2C5XHG789012','pickup_location'=>'Los Angeles, CA','delivery_location'=>'San Francisco, CA','driver_id'=>1,'fleet_vehicle_id'=>1,'charges'=>950,'status'=>'delivered','notes'=>'White glove delivery','created_at'=>now(),'updated_at'=>now()],
            ['job_number'=>'VT-2026-0002','customer_id'=>3,'vehicle_make'=>'Ford','vehicle_model'=>'F-350 Dually','vehicle_year'=>'2022','registration_number'=>'TX 9XYZ999','vin'=>'1FD8W3HT5NED12345','pickup_location'=>'Houston, TX','delivery_location'=>'Dallas, TX','driver_id'=>3,'fleet_vehicle_id'=>3,'charges'=>650,'status'=>'in_transit','notes'=>'Dually flatbed transport','created_at'=>now(),'updated_at'=>now()],
            ['job_number'=>'VT-2026-0003','customer_id'=>7,'vehicle_make'=>'Tesla','vehicle_model'=>'Model S','vehicle_year'=>'2024','registration_number'=>'FL TESLA1','vin'=>'5YJSA1E23NF456789','pickup_location'=>'Miami, FL','delivery_location'=>'Orlando, FL','driver_id'=>2,'fleet_vehicle_id'=>8,'charges'=>550,'status'=>'scheduled','notes'=>'EV – no engine run required','created_at'=>now(),'updated_at'=>now()],
            ['job_number'=>'VT-2026-0004','customer_id'=>2,'vehicle_make'=>'Harley-Davidson','vehicle_model'=>'Street Glide','vehicle_year'=>'2023','registration_number'=>'CA HDBIKE','vin'=>'1HD1KRM1XPB345678','pickup_location'=>'Long Beach, CA','delivery_location'=>'Las Vegas, NV','driver_id'=>6,'fleet_vehicle_id'=>6,'charges'=>800,'status'=>'scheduled','notes'=>'Enclosed transport requested','created_at'=>now(),'updated_at'=>now()],
            ['job_number'=>'VT-2026-0005','customer_id'=>9,'vehicle_make'=>'Lamborghini','vehicle_model'=>'Urus','vehicle_year'=>'2022','registration_number'=>'MD EURO1','vin'=>'ZPBUA1ZL4NLA23456','pickup_location'=>'Baltimore, MD','delivery_location'=>'Washington, DC','driver_id'=>4,'fleet_vehicle_id'=>4,'charges'=>1200,'status'=>'delivered','notes'=>'Exotic – enclosed flatbed only','created_at'=>now(),'updated_at'=>now()],
        ]);

        // --- AUTO RECOVERY JOBS (US tow types) ---
        $recJobs = [
            ['num'=>'REC-2026-0001','cust'=>7,'make'=>'Toyota','model'=>'Camry','year'=>'2018','plate'=>'FL ABC123','vin'=>'4T1BF1FK5JU123456','tow_type'=>'accident','police_case'=>'MPD-2026-44421','state'=>'FL','loc'=>'I-95 NB at Exit 12, Miami, FL','dest'=>'Miami Impound Lot – 1400 NW 7th Ave, Miami FL','storage_rate'=>65.00,'storage_days'=>5,'storage_charges'=>325.00,'lien_sale'=>null,'driver'=>1,'truck'=>7,'charges'=>450,'status'=>'completed','notes'=>'Two-car collision. Police case filed.'],
            ['num'=>'REC-2026-0002','cust'=>1,'make'=>'Honda','model'=>'Accord','year'=>'2020','plate'=>'CA XYZ789','vin'=>'1HGCV1F34LA234567','tow_type'=>'consent_tow','police_case'=>null,'state'=>'CA','loc'=>'5500 Atlantic Ave, Los Angeles, CA','dest'=>'LA Fleet Yard – 2200 S Main St, LA','storage_rate'=>75.00,'storage_days'=>3,'storage_charges'=>225.00,'lien_sale'=>null,'driver'=>2,'truck'=>7,'charges'=>375,'status'=>'completed','notes'=>'Owner consent – vehicle breakdown'],
            ['num'=>'REC-2026-0003','cust'=>8,'make'=>'Chevrolet','model'=>'Silverado','year'=>'2019','plate'=>'SC T123456','vin'=>'3GCPCREC5KG123456','tow_type'=>'ppi','police_case'=>null,'state'=>'SC','loc'=>'1500 Columbus St Parking Lot, Charleston, SC','dest'=>'Charleston Impound – 900 Morrison Dr, Charleston SC','storage_rate'=>55.00,'storage_days'=>12,'storage_charges'=>660.00,'lien_sale'=>Carbon::now()->addDays(15)->format('Y-m-d'),'driver'=>5,'truck'=>3,'charges'=>300,'status'=>'in_progress','notes'=>'Unauthorized parking – PPI notice posted 72hrs prior'],
            ['num'=>'REC-2026-0004','cust'=>4,'make'=>'Kenworth','model'=>'T880','year'=>'2021','plate'=>'NJ CDL001','vin'=>'1XKWDB0X01N999001','tow_type'=>'police_ordered','police_case'=>'NJPD-2026-77732','state'=>'NJ','loc'=>'NJ Turnpike MM 10.5, Elizabeth, NJ','dest'=>'Elizabeth Heavy Wrecker Yard – 400 Dowd Ave, Elizabeth NJ','storage_rate'=>250.00,'storage_days'=>2,'storage_charges'=>500.00,'lien_sale'=>null,'driver'=>4,'truck'=>3,'charges'=>1800,'status'=>'completed','notes'=>'Commercial truck breakdown, NJ State Police dispatched'],
            ['num'=>'REC-2026-0005','cust'=>9,'make'=>'Volkswagen','model'=>'Jetta','year'=>'2022','plate'=>'MD VW1234','vin'=>'3VWF17AT4KM123456','tow_type'=>'repo','police_case'=>null,'state'=>'MD','loc'=>'3500 Broening Hwy, Baltimore, MD','dest'=>'ABC Repo Storage – 500 E Patapsco Ave, Baltimore MD','storage_rate'=>60.00,'storage_days'=>0,'storage_charges'=>0,'lien_sale'=>null,'driver'=>6,'truck'=>4,'charges'=>550,'status'=>'assigned','notes'=>'Voluntary repossession – lienholder authorization received'],
            ['num'=>'REC-2026-0006','cust'=>10,'make'=>'Dodge','model'=>'Ram 1500','year'=>'2020','plate'=>'VA DODGE1','vin'=>'1C6RR7LT2LS123456','tow_type'=>'accident','police_case'=>'NPD-2026-55509','state'=>'VA','loc'=>'I-264 WB at Military Hwy, Norfolk, VA','dest'=>'Norfolk Auto Impound – 2300 VA Beach Blvd, Norfolk VA','storage_rate'=>70.00,'storage_days'=>0,'storage_charges'=>0,'lien_sale'=>null,'driver'=>1,'truck'=>7,'charges'=>500,'status'=>'open','notes'=>'Single vehicle accident, driver uninjured'],
        ];
        foreach ($recJobs as $r) {
            DB::table('auto_recovery_jobs')->insert([
                'recovery_number'=>$r['num'],'customer_id'=>$r['cust'],'vehicle_make'=>$r['make'],
                'vehicle_model'=>$r['model'],'vehicle_year'=>$r['year'],'plate_number'=>$r['plate'],
                'vin'=>$r['vin'],'tow_type'=>$r['tow_type'],'police_case_number'=>$r['police_case'],
                'incident_state'=>$r['state'],'recovery_location'=>$r['loc'],'destination'=>$r['dest'],
                'storage_rate'=>$r['storage_rate'],'storage_days'=>$r['storage_days'],'storage_charges'=>$r['storage_charges'],
                'lien_sale_date'=>$r['lien_sale'],'driver_id'=>$r['driver'],'recovery_truck_id'=>$r['truck'],
                'charges'=>$r['charges'],'status'=>$r['status'],'notes'=>$r['notes'],
                'created_at'=>now(),'updated_at'=>now(),
            ]);
        }

        // --- INVOICES, PAYMENTS, RECEIPTS ---
        $invoiceData = [
            ['cust'=>1,'type'=>'export','job_id'=>1,'inv_date'=>'2026-06-02','due_date'=>'2026-07-02','sub'=>2500,'tax_rate'=>0,'tax'=>0,'fuel'=>0,'disc'=>0,'total'=>2500,'terms'=>'net_30','po'=>'PO-GIS-2026-001','inv_status'=>'paid','pay_status'=>'paid','paid_amt'=>2500,'method'=>'ach','ref'=>'ACH-TRF-778812'],
            ['cust'=>2,'type'=>'export','job_id'=>2,'inv_date'=>'2026-06-15','due_date'=>'2026-07-15','sub'=>3200,'tax_rate'=>0,'tax'=>0,'fuel'=>150,'disc'=>0,'total'=>3350,'terms'=>'net_30','po'=>'PO-PFL-2026-002','inv_status'=>'sent','pay_status'=>'unpaid','paid_amt'=>0,'method'=>null,'ref'=>null],
            ['cust'=>3,'type'=>'export','job_id'=>3,'inv_date'=>'2026-06-10','due_date'=>'2026-07-25','sub'=>1800,'tax_rate'=>0,'tax'=>0,'fuel'=>100,'disc'=>0,'total'=>1900,'terms'=>'net_45','po'=>'PO-TCB-2026-003','inv_status'=>'sent','pay_status'=>'partially_paid','paid_amt'=>1000,'method'=>'check','ref'=>'CHK-8841'],
            ['cust'=>4,'type'=>'export','job_id'=>4,'inv_date'=>'2026-06-20','due_date'=>'2026-08-19','sub'=>2800,'tax_rate'=>0,'tax'=>0,'fuel'=>200,'disc'=>0,'total'=>3000,'terms'=>'net_60','po'=>'PO-ACS-2026-004','inv_status'=>'draft','pay_status'=>'unpaid','paid_amt'=>0,'method'=>null,'ref'=>null],
            ['cust'=>5,'type'=>'export','job_id'=>5,'inv_date'=>'2026-06-22','due_date'=>'2026-07-22','sub'=>3000,'tax_rate'=>0,'tax'=>0,'fuel'=>0,'disc'=>200,'total'=>2800,'terms'=>'net_30','po'=>'PO-STT-2026-005','inv_status'=>'draft','pay_status'=>'unpaid','paid_amt'=>0,'method'=>null,'ref'=>null],
            ['cust'=>1,'type'=>'import','job_id'=>1,'inv_date'=>'2026-06-08','due_date'=>'2026-07-08','sub'=>1800,'tax_rate'=>0,'tax'=>0,'fuel'=>0,'disc'=>0,'total'=>1800,'terms'=>'net_30','po'=>'PO-GIS-2026-006','inv_status'=>'paid','pay_status'=>'paid','paid_amt'=>1800,'method'=>'wire_transfer','ref'=>'WIRE-20260610'],
            ['cust'=>2,'type'=>'import','job_id'=>2,'inv_date'=>'2026-06-13','due_date'=>'2026-07-13','sub'=>2200,'tax_rate'=>0,'tax'=>0,'fuel'=>0,'disc'=>0,'total'=>2650,'terms'=>'net_30','po'=>'PO-PFL-2026-007','inv_status'=>'sent','pay_status'=>'unpaid','paid_amt'=>0,'method'=>null,'ref'=>null],
            ['cust'=>5,'type'=>'vehicle_transport','job_id'=>5,'inv_date'=>'2026-05-25','due_date'=>'2026-06-25','sub'=>1200,'tax_rate'=>8.875,'tax'=>106.50,'fuel'=>0,'disc'=>0,'total'=>1306.50,'terms'=>'net_30','po'=>'','inv_status'=>'paid','pay_status'=>'paid','paid_amt'=>1306.50,'method'=>'credit_card','ref'=>'CC-AUTH-9988'],
            ['cust'=>7,'type'=>'recovery','job_id'=>1,'inv_date'=>'2026-06-02','due_date'=>'2026-06-02','sub'=>450,'tax_rate'=>7.0,'tax'=>31.50,'fuel'=>0,'disc'=>0,'total'=>806.50,'terms'=>'due_on_receipt','po'=>'','inv_status'=>'sent','pay_status'=>'partially_paid','paid_amt'=>450,'method'=>'cash','ref'=>'CASH-001'],
            ['cust'=>8,'type'=>'recovery','job_id'=>3,'inv_date'=>'2026-06-12','due_date'=>'2026-07-12','sub'=>300,'tax_rate'=>6.0,'tax'=>18,'fuel'=>0,'disc'=>0,'total'=>978,'terms'=>'net_30','po'=>'','inv_status'=>'sent','pay_status'=>'unpaid','paid_amt'=>0,'method'=>null,'ref'=>null],
            ['cust'=>9,'type'=>'import','job_id'=>3,'inv_date'=>'2026-06-01','due_date'=>Carbon::now()->subDays(20)->format('Y-m-d'),'sub'=>2600,'tax_rate'=>0,'tax'=>0,'fuel'=>0,'disc'=>0,'total'=>2600,'terms'=>'net_60','po'=>'PO-MAF-2026-011','inv_status'=>'overdue','pay_status'=>'overdue','paid_amt'=>0,'method'=>null,'ref'=>null],
        ];

        foreach ($invoiceData as $idx => $inv) {
            $invNum = 'INV-2026-' . str_pad($idx + 1, 4, '0', STR_PAD_LEFT);
            $invId = DB::table('invoices')->insertGetId([
                'invoice_number'=>$invNum,'customer_id'=>$inv['cust'],'job_type'=>$inv['type'],'job_id'=>$inv['job_id'],
                'subtotal'=>$inv['sub'],'sales_tax_rate'=>$inv['tax_rate'],'tax'=>$inv['tax'],
                'fuel_surcharge'=>$inv['fuel'],'discount'=>$inv['disc'],'total_amount'=>$inv['total'],
                'invoice_date'=>$inv['inv_date'],'due_date'=>$inv['due_date'],
                'payment_terms'=>$inv['terms'],'po_number'=>$inv['po'],
                'status'=>$inv['inv_status'],'created_at'=>now(),'updated_at'=>now(),
            ]);
            $bal = $inv['total'] - $inv['paid_amt'];
            $payId = DB::table('payments')->insertGetId([
                'invoice_id'=>$invId,'customer_id'=>$inv['cust'],
                'total_amount'=>$inv['total'],'advance_payment'=>0,'received_amount'=>$inv['paid_amt'],'remaining_balance'=>$bal,
                'payment_date'=>$inv['paid_amt']>0 ? now()->subDays(rand(1,10)) : null,
                'payment_method'=>$inv['method'],'reference_number'=>$inv['ref'],
                'status'=>$inv['pay_status'],'created_at'=>now(),'updated_at'=>now(),
            ]);
            if ($inv['paid_amt'] > 0 && in_array($inv['pay_status'],['paid','partially_paid'])) {
                $rcptNum = 'RCP-2026-' . str_pad($idx + 1, 4, '0', STR_PAD_LEFT);
                DB::table('receipts')->insert([
                    'receipt_number'=>$rcptNum,'payment_id'=>$payId,'customer_id'=>$inv['cust'],
                    'amount'=>$inv['paid_amt'],'receipt_date'=>now()->subDays(rand(1,5)),
                    'payment_method'=>$inv['method'],'reference_number'=>$inv['ref'],
                    'created_at'=>now(),'updated_at'=>now(),
                ]);
            }
        }

        $this->command->info('✅ Demo data seeded successfully!');
        $this->command->info(' Customers: ' . DB::table('customers')->count());
        $this->command->info(' Drivers: ' . DB::table('drivers')->count());
        $this->command->info(' Vehicles: ' . DB::table('fleet_vehicles')->count());
        $this->command->info(' Export Jobs: ' . DB::table('export_container_jobs')->count());
        $this->command->info(' Import Jobs: ' . DB::table('import_container_jobs')->count());
        $this->command->info(' VT Jobs: ' . DB::table('vehicle_transport_jobs')->count());
        $this->command->info(' Recovery: ' . DB::table('auto_recovery_jobs')->count());
        $this->command->info(' Invoices: ' . DB::table('invoices')->count());
        $this->command->info(' Payments: ' . DB::table('payments')->count());
        $this->command->info(' Receipts: ' . DB::table('receipts')->count());
    }
}
