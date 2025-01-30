<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandTableSeeder extends Seeder {
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run() {
		Brand::truncate();

		$brands = [
			['name' => 'Combur', 'description' => 'Combur', 'status' => 1, 'url' => 'www.combur.com', 'company_id' => 1, 'created_by' => 2, 'approval_status' => 1, 'approved_by' => 2],
			['name' => 'Multistix', 'description' => 'Siemens', 'status' => 1, 'url' => 'www.todo.com', 'company_id' => 2, 'created_by' => 2, 'approval_status' => 1, 'approved_by' => 2],
			['name' => 'BHR Pharmaceuticals	', 'description' => 'Brands produced by BHR Pharmaceuticals', 'status' => 1, 'url' => '	https://www.bhr.co.uk/', 'company_id' => 3, 'created_by' => 2, 'approval_status' => 1, 'approved_by' => 2],
			['name' => 'ORBIS', 'description' => 'Organizacion de Reactivos Biologicos e Inmuologia, S.A. de C.V.', 'company_id' => 4],
			['name' => 'ACON', 'description' => 'ACON Laboratories, Inc. 10125 Mesa Rim Road San Diego, CA 92121, USA', 'company_id' => 5],
			['name' => 'Generic', 'description' => 'Used for Generic Tests', 'company_id' => 6],
			['name' => 'Yercon', 'description' => 'Yercon', 'company_id' => 7],
			['name' => 'Bayer', 'description' => 'Bayer Brands', 'company_id' => 8],
			['name' => 'Ascensia Diabetes Care', 'description' => 'Ascensia Diabetes Care', 'company_id' => 9],
			['name' => 'AZO', 'description' => 'AZO', 'company_id' => 10],
			['name' => 'DFI', 'description' => 'DFI Co.,Ltd 388-25, Gom-ro, Jillye-myeon, Gimhae-si, Gyeongsangnam-do, Korea', 'company_id' => 11],
			['name' => 'Atlas Medical', 'description' => 'Atlas Medical William James House, Cowley Rd Cambridge CB4 0WX United Kingdom Tel: +44 (0) 1223 858 910 Fax: +44 (0) 1223 858 524 Email: info@atlas-medical.com', 'company_id' => 12],
			['name' => 'Healthywiser', 'description' => 'HealthyWiser LLC 109 East 17th Street Suite 420 Cheyenne, WY 82001 USA', 'company_id' => 13],
			['name' => 'AllTest', 'description' => 'Hangzhou AllTest Biotech Co.,Ltd #550, Yinhai Street Hangzhou Economic & Technological Development Area, Hangzhou -310018, P.R. China', 'company_id' => 14],
			['name' => 'Analyticon', 'description' => 'Analyticon Biotechnologies AG D-35104 Lichtenfels Germany', 'company_id' => 15],
			['name' => 'Erba Mannheim', 'description' => 'Erba Lachema s.r.o Karasek 2219/1d 621 00 Brno. CZ', 'company_id' => 16],
			['name' => 'Just Fitter', 'description' => 'Just Fitter PO Box 803338 # 57363, Chicago, IL 60680-3338. United States Phone: 1-888-297-8388 Email: Support@justfitter.com', 'company_id' => 17],
			['name' => 'Stanbio Laboratory', 'description' => 'EKF Diagnostics Inc. USA Stanbio Laboratory 1261 N Main St, Boerne TX 78006 USA', 'company_id' => 18],
			['name' => 'Aristo Pharma GmbH', 'description' => 'Aristo Pharma GmbH Wallenroder Straße 8-10 13435 Berlin Tel.: +49 (0) 30 - 710 94 - 4200 Fax: +49 (0) 30 - 710 94 - 4250 Email: info@aristo-pharma.de Geschäftsführung: Dr. Stefan Koch (Vorsitzender), Anton Karremann, Dr. Guido Zimmermann Am', 'company_id' => 19],
			['name' => 'Life2O', 'description' => 'Unknown', 'company_id' => 20],
			['name' => 'Complete Natural Products', 'description' => '1265 West 1275 North Suite #7 Centerville, UT 84014 United States of America +1-888-648-4442', 'company_id' => 21],
			['name' => 'Nal von minden GmbH', 'description' => 'Carl-Zeiss-Strasse 12 47445 Moers Germany	', 'company_id' => 22],
			['name' => 'Pulox', 'description' => 'PULOX Pulsoximeter Shop, Novidion GmbH', 'company_id' => 23],
			['name' => 'Easy@Home', 'description' => 'Easy Healthcare Corporation Shore Dr Ste B Burr Ridge IL 60527 +1 (630) 887-7999', 'company_id' => 24],
			['name' => 'Dirui', 'description' => 'CORPORATE OFFICE 2nd Floor, Vora Plaza, B-Wing, Navghar, Vasai (E). Dist. Palghar, Maharashtra - 401 210, INDIA. + 91 - 250 - 2392924 - 2392889 - 2392878 Helpline : +91 9890430366 info@raphadiag.com', 'company_id' => 25],
			['name' => 'MedLab Diagnostics', 'description' => 'MeLab Diagnostics 1968 S. Coast Hwy – #551 Laguna Beach – California 92651 United States of America info@medlabdiagnostics.org', 'company_id' => 26],
			['name' => 'Vansful', 'description' => 'Changchun Wancheng Bio Electron Co.,Ltd Cel/WhatsApp/WeChatl: +86-13372531240 Email:sales02@ccwancheng.com', 'company_id' => 27],
			['name' => 'Diagnox', 'description' => 'Diagnox LLC Star Ct #T2, Plano TX 75074 Email: contact@diagnoxhealth.com Tel: +1-972-963-0020', 'company_id' => 28],
			['name' => 'Areta', 'description' => 'Areta', 'company_id' => 29],
			['name' => 'Elanee', 'description' => 'Grünspecht Naturprodukte GmbH Münchener Str. 21 85123 Karlskron Germany', 'company_id' => 30],
			['name' => '1 PURI KIT', 'description' => 'Holder for promotional Products', 'company_id' => 31],
		];

		foreach ($brands as $key => $value) {
			Brand::create($value);
		}
	}
}
