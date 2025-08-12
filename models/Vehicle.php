<?php
/**
 * Vehicle Model
 * Handles vehicle-related database operations
 */

class Vehicle extends Model {
    protected $table = "vehicles";
    protected $fillable = [
        "registration_number", "make", "model", "year", "color", 
        "transmission", "fuel_type", "status", "last_maintenance", 
        "created_at", "updated_at"
    ];
    
    /**
     * Get available vehicles
     */
    public function getAvailableVehicles() {
        return $this->findAllBy("status", "available");
    }
    
    /**
     * Get vehicle by registration
     */
    public function getByRegistration($registration) {
        return $this->findBy("registration_number", $registration);
    }
    
    /**
     * Update maintenance date
     */
    public function updateMaintenance($id) {
        return $this->update($id, ["last_maintenance" => date("Y-m-d")]);
    }
    
    /**
     * Get vehicles by type
     */
    public function getByTransmission($transmission) {
        return $this->findAllBy("transmission", $transmission);
    }
}
