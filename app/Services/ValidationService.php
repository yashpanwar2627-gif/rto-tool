<?php

namespace App\Services;

use App\Models\VehicleDetail;

class ValidationService
{
    /**
     * Vehicle RC pattern: 2 uppercase letters, 2 digits, 1-2 uppercase letters, 4 digits
     * Example: MH12AB1234 or MH12A1234
     */
    const VEHICLE_RC_PATTERN = '/^[A-Z]{2}[0-9]{2}[A-Z]{1,2}[0-9]{4}$/';

    /**
     * Mobile number pattern: exactly 10 digits
     */
    const MOBILE_PATTERN = '/^[0-9]{10}$/';

    /**
     * Chassis number pattern: exactly 17 alphanumeric characters
     */
    const CHASSIS_PATTERN = '/^[A-Z0-9]{17}$/';

    /**
     * Engine number pattern: 6-20 alphanumeric characters
     */
    const ENGINE_PATTERN = '/^[A-Z0-9]{6,20}$/';

    /**
     * Validate Vehicle RC number format.
     *
     * @param string $rc
     * @return bool
     */
    public function validateVehicleRC(string $rc): bool
    {
        return (bool) preg_match(self::VEHICLE_RC_PATTERN, strtoupper($rc));
    }

    /**
     * Validate mobile number format (10 digits).
     *
     * @param string $mobile
     * @return bool
     */
    public function validateMobileNumber(string $mobile): bool
    {
        return (bool) preg_match(self::MOBILE_PATTERN, $mobile);
    }

    /**
     * Validate chassis number format (17 alphanumeric characters).
     *
     * @param string $chassis
     * @return bool
     */
    public function validateChassisNumber(string $chassis): bool
    {
        return (bool) preg_match(self::CHASSIS_PATTERN, strtoupper($chassis));
    }

    /**
     * Validate engine number format (6-20 alphanumeric characters).
     *
     * @param string $engine
     * @return bool
     */
    public function validateEngineNumber(string $engine): bool
    {
        return (bool) preg_match(self::ENGINE_PATTERN, strtoupper($engine));
    }

    /**
     * Check if Vehicle RC is unique (not already registered).
     *
     * @param string $rc
     * @param int|null $excludeApplicationId Application ID to exclude from check
     * @return bool
     */
    public function isRCUnique(string $rc, ?int $excludeApplicationId = null): bool
    {
        $query = VehicleDetail::where('vehicle_rc', strtoupper($rc));

        if ($excludeApplicationId) {
            $query->where('application_id', '!=', $excludeApplicationId);
        }

        return !$query->exists();
    }

    /**
     * Validate Aadhar number format (12 digits).
     *
     * @param string $aadhar
     * @return bool
     */
    public function validateAadharNumber(string $aadhar): bool
    {
        return (bool) preg_match('/^[0-9]{12}$/', $aadhar);
    }

    /**
     * Get validation errors for vehicle details.
     *
     * @param array $data
     * @param int|null $excludeApplicationId
     * @return array
     */
    public function validateVehicleDetails(array $data, ?int $excludeApplicationId = null): array
    {
        $errors = [];

        if (!empty($data['vehicle_rc']) && !$this->validateVehicleRC($data['vehicle_rc'])) {
            $errors['vehicle_rc'] = 'Invalid Vehicle RC format. Expected format: MH12AB1234';
        }

        if (!empty($data['vehicle_rc']) && !$this->isRCUnique($data['vehicle_rc'], $excludeApplicationId)) {
            $errors['vehicle_rc'] = 'This Vehicle RC is already registered.';
        }

        if (!empty($data['mobile_number']) && !$this->validateMobileNumber($data['mobile_number'])) {
            $errors['mobile_number'] = 'Mobile number must be exactly 10 digits.';
        }

        if (!empty($data['chassis_number']) && !$this->validateChassisNumber($data['chassis_number'])) {
            $errors['chassis_number'] = 'Chassis number must be exactly 17 alphanumeric characters.';
        }

        if (!empty($data['engine_number']) && !$this->validateEngineNumber($data['engine_number'])) {
            $errors['engine_number'] = 'Engine number must be 6-20 alphanumeric characters.';
        }

        if (!empty($data['aadhar_number']) && !$this->validateAadharNumber($data['aadhar_number'])) {
            $errors['aadhar_number'] = 'Aadhar number must be exactly 12 digits.';
        }

        return $errors;
    }
}
