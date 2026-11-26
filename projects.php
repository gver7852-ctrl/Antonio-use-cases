<?php
return [
    [
        'n' => 1, 'class' => 'Inventory', 'tab' => 'Equipment',
        'title' => 'Equipment Information System',
        'folder' => 'equipment-system', 'db' => 'equipment_db', 'table' => 'equipment',
        'problem' => 'A school laboratory keeps its equipment inventory on paper. The technician needs to find an equipment type, correct its brand or storage location, and update the number of units owned.',
        'rule' => 'All fields are required. Quantity is a whole number of zero or more, and zero is valid.',
        'fields' => ['equipment_name', 'brand', 'storage_location', 'quantity'],
    ],
    [
        'n' => 2, 'class' => 'Registration', 'tab' => 'Activities',
        'title' => 'Activity Registration Information System',
        'folder' => 'activity-registration-system', 'db' => 'activity_registration_db', 'table' => 'registrations',
        'problem' => 'A community center records activity registrations on paper. The coordinator needs to look up activities, correct details, and mark a registration as withdrawn while keeping its record.',
        'rule' => 'All fields are required. Status is either Registered or Withdrawn, checked by a dropdown and again in PHP.',
        'fields' => ['registration_number', 'participant_name', 'activity_name', 'event_period', 'status'],
    ],
    [
        'n' => 3, 'class' => 'Personnel', 'tab' => 'Employees',
        'title' => 'Employee Information System',
        'folder' => 'employee-system', 'db' => 'employee_db', 'table' => 'employees',
        'problem' => 'A small company uses separate sheets for employee contact and duty details across four numbered shifts. The office clerk needs to update an existing record when details change.',
        'rule' => 'All fields are required. The email must be valid and the shift number must be 1, 2, 3, or 4.',
        'fields' => ['employee_number', 'full_name', 'email', 'department', 'shift_number'],
    ],
    [
        'n' => 4, 'class' => 'Rental', 'tab' => 'Rentals',
        'title' => 'Vehicle Rental Information System',
        'folder' => 'vehicle-rental-system', 'db' => 'vehicle_rental_db', 'table' => 'rentals',
        'problem' => 'A small vehicle rental shop records rentals in a notebook. The clerk needs to find customer details, correct plate numbers, and update rental start or return dates.',
        'rule' => 'All fields are required. Dates must be real YYYY-MM-DD dates and the return date must be later than the start date.',
        'fields' => ['customer_name', 'vehicle_plate', 'rental_start', 'return_date'],
    ],
    [
        'n' => 5, 'class' => 'Services', 'tab' => 'Salon',
        'title' => 'Service Information System',
        'folder' => 'service-system', 'db' => 'service_db', 'table' => 'services',
        'problem' => 'A small salon lists its services, fees, and remaining slots for the week on paper. The receptionist needs to find services, correct fees, and update available slots.',
        'rule' => 'All fields are required. Fee is zero or more with up to two decimals. Slots are a whole number of zero or more.',
        'fields' => ['service_name', 'category', 'fee', 'available_slots'],
    ],
];
