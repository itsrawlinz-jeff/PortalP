<?php
class ModelExtensionTotalProductBundlesTotal extends Model {
	public function getTotal(&$total_data) {
		// Safely no-op if bundle total extension files are missing in this local environment.
		return;
	}
}
