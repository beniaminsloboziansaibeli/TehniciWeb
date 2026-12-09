<?php


require_once __DIR__ . '/../config.php';


function read_reservations() {
    if (!file_exists(RESERVATIONS_FILE)) {
        return [];
    }
    
    $fileHandle = @fopen(RESERVATIONS_FILE, 'r');
    if (!$fileHandle) {
        return [];
    }
    
    if (!flock($fileHandle, LOCK_SH)) {
        fclose($fileHandle);
        return [];
    }
    
    rewind($fileHandle);
    $raw = stream_get_contents($fileHandle);
    flock($fileHandle, LOCK_UN);
    fclose($fileHandle);
    
    if (empty($raw)) {
        return [];
    }
    
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}


function write_reservations($reservations) {
    // Encode first: if this fails, the existing file must stay untouched.
    $encoded = json_encode(array_values($reservations), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($encoded === false) {
        return false;
    }

    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }

    $fileHandle = @fopen(RESERVATIONS_FILE, 'c+');
    if (!$fileHandle) {
        return false;
    }

    if (!flock($fileHandle, LOCK_EX)) {
        fclose($fileHandle);
        return false;
    }

    rewind($fileHandle);
    ftruncate($fileHandle, 0);
    $written = fwrite($fileHandle, $encoded . PHP_EOL);
    fflush($fileHandle);
    flock($fileHandle, LOCK_UN);
    fclose($fileHandle);

    return $written !== false && $written > 0;
}


/**
 * Appends one reservation. Reading and writing happen under the same
 * exclusive lock, so two simultaneous submissions cannot overwrite each other.
 */
function append_reservation(array $reservation) {
    $encodedCheck = json_encode($reservation);
    if ($encodedCheck === false) {
        return false;
    }

    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }

    $fileHandle = @fopen(RESERVATIONS_FILE, 'c+');
    if (!$fileHandle) {
        return false;
    }

    if (!flock($fileHandle, LOCK_EX)) {
        fclose($fileHandle);
        return false;
    }

    rewind($fileHandle);
    $decoded = json_decode((string) stream_get_contents($fileHandle), true);
    $reservations = is_array($decoded) && array_is_list($decoded) ? $decoded : [];
    $reservations[] = $reservation;

    $encoded = json_encode($reservations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $ok = false;
    if ($encoded !== false) {
        rewind($fileHandle);
        ftruncate($fileHandle, 0);
        $ok = fwrite($fileHandle, $encoded . PHP_EOL) !== false;
        fflush($fileHandle);
    }

    flock($fileHandle, LOCK_UN);
    fclose($fileHandle);

    return $ok;
}


function get_reservation_by_id($id) {
    $reservations = read_reservations();
    
    foreach ($reservations as $reservation) {
        if (($reservation['id'] ?? null) === $id) {
            return $reservation;
        }
    }
    
    return null;
}


function update_reservation($id, $updates) {
    $reservations = read_reservations();
    $found = false;
    
    foreach ($reservations as &$reservation) {
        if (($reservation['id'] ?? null) === $id) {
            // Only allow updating specific fields
            $allowed_fields = ['status', 'date', 'time', 'guests', 'note'];
            
            foreach ($allowed_fields as $field) {
                if (array_key_exists($field, $updates)) {
                    $reservation[$field] = $updates[$field];
                }
            }
            
            $found = true;
            break;
        }
    }
    
    if ($found) {
        return write_reservations($reservations);
    }
    
    return false;
}

/**
 * Delete reservation
 */
function delete_reservation($id) {
    $reservations = read_reservations();
    $filtered = array_filter($reservations, function($res) use ($id) {
        return ($res['id'] ?? null) !== $id;
    });
    
    $was_deleted = count($filtered) < count($reservations);
    
    if ($was_deleted) {
        return write_reservations(array_values($filtered));
    }
    
    return false;
}

/**
 * Get reservations with filters
 */
function get_filtered_reservations($filters = []) {
    $reservations = read_reservations();
    
    // Apply filters
    if (!empty($filters['status'])) {
        $reservations = array_filter($reservations, function($res) use ($filters) {
            $status = $res['status'] ?? 'new';
            return $status === $filters['status'];
        });
    }
    
    if (!empty($filters['date_filter'])) {
        $today = date('Y-m-d');
        $reservations = array_filter($reservations, function($res) use ($filters, $today) {
            $res_date = $res['date'] ?? '';
            
            if ($filters['date_filter'] === 'today') {
                return $res_date === $today;
            } elseif ($filters['date_filter'] === 'upcoming') {
                return $res_date >= $today;
            }
            
            return true;
        });
    }
    
    if (!empty($filters['search'])) {
        $search = strtolower(trim($filters['search']));
        $reservations = array_filter($reservations, function($res) use ($search) {
            $name = strtolower($res['name'] ?? '');
            $phone = strtolower($res['phone'] ?? '');
            
            return strpos($name, $search) !== false || strpos($phone, $search) !== false;
        });
    }
    
    return $reservations;
}

/**
 * Sort reservations by field
 */
function sort_reservations(&$reservations, $sort_by = 'created_at', $order = 'desc') {
    usort($reservations, function($a, $b) use ($sort_by, $order) {
        $val_a = $a[$sort_by] ?? '';
        $val_b = $b[$sort_by] ?? '';
        
        if ($sort_by === 'guests' || $sort_by === 'id') {
            // Numeric sort
            $cmp = $val_a <=> $val_b;
        } else {
            // String sort
            $cmp = strcmp($val_a, $val_b);
        }
        
        return $order === 'asc' ? $cmp : -$cmp;
    });
}


function export_to_csv($reservations) {
    $headers = ['ID', 'Created At', 'Name', 'Phone', 'Email', 'Date', 'Time', 'Guests', 'Area', 'Note', 'Status'];
    
    // Create CSV content
    $output = fopen('php://memory', 'r+');
    fputcsv($output, $headers, ',', '"', '\\');
    
    foreach ($reservations as $res) {
        $row = [
            $res['id'] ?? '',
            $res['created_at'] ?? '',
            $res['name'] ?? '',
            $res['phone'] ?? '',
            $res['email'] ?? '',
            $res['date'] ?? '',
            $res['time'] ?? '',
            $res['guests'] ?? '',
            $res['area'] ?? '',
            $res['note'] ?? '',
            $res['status'] ?? 'new'
        ];
        fputcsv($output, $row, ',', '"', '\\');
    }
    
    rewind($output);
    $csv = stream_get_contents($output);
    fclose($output);
    
    return $csv;
}


function validate_reservation_update($data) {
    $errors = [];
    
    if (array_key_exists('date', $data)) {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date'])) {
            $errors['date'] = 'Invalid date format';
        } elseif ($data['date'] < date('Y-m-d')) {
            $errors['date'] = 'Date cannot be in the past';
        }
    }
    
    if (array_key_exists('time', $data)) {
        if (!preg_match('/^\d{1,2}:\d{2}$/', $data['time'])) {
            $errors['time'] = 'Invalid time format';
        } else {
            $time = strtotime($data['time']);
            $opening = strtotime(OPENING_HOURS_START);
            $closing = strtotime(OPENING_HOURS_END);
            
            if ($time === false || $time < $opening || $time > $closing) {
                $errors['time'] = sprintf('Time must be between %s and %s', OPENING_HOURS_START, OPENING_HOURS_END);
            }
        }
    }
    
    if (array_key_exists('guests', $data)) {
        $guests = (int)$data['guests'];
        if ($guests < 1 || $guests > 12) {
            $errors['guests'] = 'Guests must be between 1 and 12';
        }
    }
    
    if (array_key_exists('status', $data)) {
        if (!array_key_exists($data['status'], RESERVATION_STATUSES)) {
            $errors['status'] = 'Invalid status';
        }
    }
    
    if (array_key_exists('note', $data)) {
        if (strlen($data['note']) > 300) {
            $errors['note'] = 'Note must be 300 characters or less';
        }
    }
    
    return $errors;
}
