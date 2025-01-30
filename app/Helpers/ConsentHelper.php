<?php

namespace App\Helpers;

class ConsentHelper {
	public function getDBConsentType($type) {
		$data = null;

		switch ($type) {
			case 'terms-conditions':
				$data['shortName'] = 'terms';
				$data['longName'] = 'Terms & Conditions';
				break;
			case 'privacy-policy':
				$data['shortName'] = 'privacy';
				$data['longName'] = 'Privacy Policy';
				break;
			case 'marketing':
				$data['shortName'] = 'marketing';
				$data['longName'] = 'Marketing';
				break;
		}

		return $data;
	}
}
