<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanyTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		Company::truncate();

		$companies = [
			['name' => 'Roche Diagnostics', 'description' => '', 'website' => 'www.roche.com', 'address' => 'Roche'],
			['name' => 'Siemens', 'description' => '', 'website' => 'www.siemens-healthineers.com', 'address' => 'Germany'],
			['name' => 'BHR Pharmaceuticals', 'description' => '', 'website' => 'www.bhr.co.uk', 'address' => '41 Centenary Business Centre. Hammond Close. Nuneaton. Warwickshire. CV11 6RY. +44 2476 377 210 / +44 2476 375 151. info@bhr.co.uk'],
			['name' => 'Organizacion de Reactivos Biologicos e Inmuologia, S.A. de C.V.', 'description' => '', 'website' => 'https://orbimexico.com/', 'address' => 'Organizacion de Reactivos Biologicos e Inmuologia, S.A. de C.V. Av. Coyoacan No. 826 Col. Del Valle 03100 Mexico, D.F. Tel. 5575-5515, 5575-5613'],
			['name' => 'ACON', 'description' => 'ACON Laboratories, Inc. 10125 Mesa Rim Road San Diego, CA 92121, USA'],
			['name' => 'Generic', 'description' => 'Used for Generic Tests'],
			['name' => 'Yercon', 'description' => 'Yercon'],
			['name' => 'Bayer', 'description' => 'Bayer Brands'],
			['name' => 'Ascensia Diabetes Care', 'description' => 'Ascensia Diabetes Care'],
			['name' => 'AZO', 'description' => 'AZO'],
			['name' => 'DFI', 'description' => 'DFI Co.,Ltd 388-25, Gom-ro, Jillye-myeon, Gimhae-si, Gyeongsangnam-do, Korea'],
			['name' => 'Atlas Medical', 'description' => 'Atlas Medical William James House, Cowley Rd Cambridge CB4 0WX United Kingdom Tel: +44 (0) 1223 858 910 Fax: +44 (0) 1223 858 524 Email: info@atlas-medical.com'],
			['name' => 'Healthywiser', 'description' => 'HealthyWiser LLC 109 East 17th Street Suite 420 Cheyenne, WY 82001 USA'],
			['name' => 'AllTest', 'description' => 'Hangzhou AllTest Biotech Co.,Ltd #550, Yinhai Street Hangzhou Economic & Technological Development Area, Hangzhou -310018, P.R. China'],
			['name' => 'Analyticon', 'description' => 'Analyticon Biotechnologies AG D-35104 Lichtenfels Germany'],
			['name' => 'Erba Mannheim', 'description' => 'Erba Lachema s.r.o Karasek 2219/1d 621 00 Brno. CZ'],
			['name' => 'Just Fitter', 'description' => 'Just Fitter PO Box 803338 # 57363, Chicago, IL 60680-3338. United States Phone: 1-888-297-8388 Email: Support@justfitter.com'],
			['name' => 'Stanbio Laboratory', 'description' => 'EKF Diagnostics Inc. USA Stanbio Laboratory 1261 N Main St, Boerne TX 78006 USA'],
			['name' => 'Aristo Pharma GmbH', 'description' => 'Aristo Pharma GmbH Wallenroder Straße 8-10 13435 Berlin Tel.: +49 (0) 30 - 710 94 - 4200 Fax: +49 (0) 30 - 710 94 - 4250 Email: info@aristo-pharma.de Geschäftsführung: Dr. Stefan Koch (Vorsitzender), Anton Karremann, Dr. Guido Zimmermann Am'],
			['name' => 'Life20', 'description' => 'Unknown'],
			['name' => 'Complete Natural Products', 'description' => '1265 West 1275 North Suite #7 Centerville, UT 84014 United States of America +1-888-648-4442'],
			['name' => 'Nal von minden GmbH', 'description' => 'Carl-Zeiss-Strasse 12 47445 Moers Germany	'],
			['name' => 'Pulox', 'description' => 'PULOX Pulsoximeter Shop, Novidion GmbH'],
			['name' => 'Easy@Home', 'description' => 'Easy Healthcare Corporation Shore Dr Ste B Burr Ridge IL 60527 +1 (630) 887-7999'],
			['name' => 'Dirui', 'description' => 'CORPORATE OFFICE 2nd Floor, Vora Plaza, B-Wing, Navghar, Vasai (E). Dist. Palghar, Maharashtra - 401 210, INDIA. + 91 - 250 - 2392924 - 2392889 - 2392878 Helpline : +91 9890430366 info@raphadiag.com'],
			['name' => 'MedLab Diagnostics', 'description' => 'MeLab Diagnostics 1968 S. Coast Hwy – #551 Laguna Beach – California 92651 United States of America info@medlabdiagnostics.org'],
			['name' => 'Vansful', 'description' => 'Changchun Wancheng Bio Electron Co.,Ltd Cel/WhatsApp/WeChatl: +86-13372531240 Email:sales02@ccwancheng.com'],
			['name' => 'Diagnox', 'description' => 'Diagnox LLC Star Ct #T2, Plano TX 75074 Email: contact@diagnoxhealth.com Tel: +1-972-963-0020'],
			['name' => 'Areta', 'description' => 'Areta'],
			['name' => 'Elanee', 'description' => 'Grünspecht Naturprodukte GmbH Münchener Str. 21 85123 Karlskron Germany'],
			['name' => '1 PURI KIT', 'description' => 'Holder for promotional Products'],
		];

		foreach ($companies as $key => $value) {
			Company::create($value);
		}
	}
}
