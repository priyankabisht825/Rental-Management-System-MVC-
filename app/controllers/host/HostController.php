<?php
declare(strict_types=1);

require_once __DIR__ . '/../../models/host/HostModel.php';
require_once __DIR__ . '/../../services/HostMailer.php';

class HostController
{
    private HostModel $hostModel;

    public function __construct()
    {
        $this->hostModel = new HostModel();
    }

    public function becomeHost(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=login&host=1');
            exit;
        }

        $userId     = (int)$_SESSION['user_id'];
        $hostStatus = $this->hostModel->getHostStatus($userId);

        if ($hostStatus === 'approved') {
            $_SESSION['host_status'] = 'approved';
            header('Location: ' . URLROOT . '/index.php?module=host&page=dashboard');
            exit;
        }

        $message = '';
        $error   = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($hostStatus === 'pending') {
                $message = 'Your host request is already submitted. Please wait for admin approval.';
            } else {
                $this->hostModel->requestBecomeHost($userId);
                $_SESSION['host_status'] = 'pending';
                $hostStatus = 'pending';

                $adminEmail = $this->hostModel->getAdminEmail();
                $mailer     = new HostMailer();
                $mailer->sendPropertySubmittedMail($adminEmail, [
                    'name'  => $_SESSION['user_name']  ?? '',
                    'email' => $_SESSION['user_email'] ?? '',
                ], [
                    'title' => 'Host account request',
                    'city'  => '',
                    'price' => '',
                ]);
                $mailer->sendHostRequestReceivedMail(
                    (string) ($_SESSION['user_email'] ?? ''),
                    (string) ($_SESSION['user_name'] ?? 'Host')
                );

                $message = 'Your request to become a host has been submitted. The admin will review and notify you by email.';
            }
        }

        $this->render('host/become-host.php', [
            'pageTitle' => 'Become a Host | RealSpace',
            'bodyClass' => '',
            'pageData'  => [
                'host_status' => $hostStatus,
                'message'     => $message,
                'error'       => $error,
            ],
        ]);
    }

    public function submitProperty(): void
    {
        $this->requireApprovedHost();

        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title          = trim($_POST['title']          ?? '');
            $description    = trim($_POST['description']    ?? '');
            $price          = (float)($_POST['price']       ?? 0);
            $city           = trim($_POST['city']           ?? '');
            $state          = trim($_POST['state']          ?? '');
            $country        = trim($_POST['country']        ?? 'India');
            $pincode        = trim($_POST['pincode']        ?? '');
            $propertyType   = trim($_POST['property_type']  ?? 'Apartment');
            $listingStatus  = trim($_POST['listing_status'] ?? 'For Rent');
            $beds           = max(0, (int)($_POST['beds']       ?? 0));
            $baths          = max(0, (int)($_POST['baths']      ?? 0));
            $areaSqft       = max(0, (int)($_POST['area_sqft']  ?? 0));
            $amenities      = (array)($_POST['amenities']   ?? []);
            $imageUrls      = [];

            if (!empty($_FILES['property_images']['name'][0])) {
                $files     = $_FILES['property_images'];
                $allowed   = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                $maxSize   = 5 * 1024 * 1024;
                $uploadDir = ROOTPATH . '/public/uploads/properties/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                foreach ($files['tmp_name'] as $idx => $tmpName) {
                    if ($files['error'][$idx] !== UPLOAD_ERR_OK) continue;
                    if ($files['size'][$idx] > $maxSize) {
                        $error = 'Each image must be under 5MB.';
                        break;
                    }
                    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeType = finfo_file($finfo, $tmpName);
                    finfo_close($finfo);

                    if (!in_array($mimeType, $allowed, true)) {
                        $error = 'Only JPG, PNG, WEBP or GIF images are allowed.';
                        break;
                    }

                    $ext      = pathinfo($files['name'][$idx], PATHINFO_EXTENSION);
                    $filename = 'property_' . time() . '_' . $idx . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);

                    if (move_uploaded_file($tmpName, $uploadDir . $filename)) {
                        $imageUrls[] = URLROOT . '/uploads/properties/' . $filename;
                    }
                }
            }

            $validTypes    = ['Villa','Apartment','Family House','Studio','Penthouse','Condo'];
            $validStatuses = ['For Rent'];

            if ($error === '' && ($title === '' || $city === '' || $state === '' || $price <= 0)) {
                $error = 'Title, location (city & state), and a valid price are required.';
            } elseif ($description === '') {
                $error = 'Please provide a description for your property.';
            } elseif (!in_array($propertyType, $validTypes, true)) {
                $error = 'Please select a valid property type.';
            } elseif (!in_array($listingStatus, $validStatuses, true)) {
                $error = 'Please select a valid listing status.';
            } elseif ($areaSqft <= 0) {
                $error = 'Please enter a valid property area (sqft).';
            } else {
                $this->hostModel->submitProperty((int)$_SESSION['user_id'], [
                    'title'          => $title,
                    'description'    => $description,
                    'price'          => $price,
                    'city'           => $city,
                    'state'          => $state,
                    'country'        => $country,
                    'pincode'        => $pincode,
                    'property_type'  => $propertyType,
                    'listing_status' => $listingStatus,
                    'beds'           => $beds,
                    'baths'          => $baths,
                    'area_sqft'      => $areaSqft,
                    'amenities'      => $amenities,
                    'image_url'      => $imageUrls[0] ?? '',
                    'image_urls'     => $imageUrls,
                ]);

                $adminEmail = $this->hostModel->getAdminEmail();
                $mailer     = new HostMailer();
                $mailer->sendPropertySubmittedMail($adminEmail, [
                    'name'  => $_SESSION['user_name']  ?? '',
                    'email' => $_SESSION['user_email'] ?? '',
                ], [
                    'title' => $title,
                    'city'  => $city,
                    'price' => $price,
                ]);

                $success = 'Your property has been submitted successfully! It will appear on the site once the admin approves it.';
            }
        }

        $this->render('host/submit.php', [
            'pageTitle' => 'Submit Property | RealSpace',
            'bodyClass' => '',
            'pageData'  => ['error' => $error, 'success' => $success],
        ]);
    }

    public function myProperties(): void
    {
        $this->requireApprovedHost();

        $properties = $this->hostModel->getMyProperties((int)$_SESSION['user_id']);

        $this->render('host/my-properties.php', [
            'pageTitle' => 'My Properties | RealSpace',
            'bodyClass' => '',
            'pageData'  => ['properties' => $properties],
        ]);
    }
    public function editProperty(): void
    {
        $this->requireApprovedHost();

        $propertyId = (int)($_GET['id'] ?? 0);
        if (!$propertyId) {
            header('Location: ' . URLROOT . '/index.php?module=host&page=my-properties');
            exit;
        }

        // Sirf apni property edit kar sake
        $property = $this->hostModel->getPropertyById($propertyId, (int)$_SESSION['user_id']);
        if (!$property) {
            header('Location: ' . URLROOT . '/index.php?module=host&page=my-properties');
            exit;
        }

        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title         = trim($_POST['title']          ?? '');
            $description   = trim($_POST['description']    ?? '');
            $price         = (float)($_POST['price']       ?? 0);
            $city          = trim($_POST['city']           ?? '');
            $state         = trim($_POST['state']          ?? '');
            $country       = trim($_POST['country']        ?? 'India');
            $pincode       = trim($_POST['pincode']        ?? '');
            $propertyType  = trim($_POST['property_type']  ?? 'Apartment');
            $listingStatus = trim($_POST['listing_status'] ?? 'For Rent');
            $beds          = max(0, (int)($_POST['beds']      ?? 0));
            $baths         = max(0, (int)($_POST['baths']     ?? 0));
            $areaSqft      = max(0, (int)($_POST['area_sqft'] ?? 0));
            $amenities     = (array)($_POST['amenities']   ?? []);
            $imageUrls     = [];

            if (!empty($_FILES['property_images']['name'][0])) {
                $files     = $_FILES['property_images'];
                $allowed   = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                $maxSize   = 5 * 1024 * 1024;
                $uploadDir = ROOTPATH . '/public/uploads/properties/';

                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                foreach ($files['tmp_name'] as $idx => $tmpName) {
                    if ($files['error'][$idx] !== UPLOAD_ERR_OK) continue;
                    if ($files['size'][$idx] > $maxSize) { $error = 'Each image must be under 5MB.'; break; }

                    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeType = finfo_file($finfo, $tmpName);
                    finfo_close($finfo);

                    if (!in_array($mimeType, $allowed, true)) { $error = 'Only JPG, PNG, WEBP or GIF allowed.'; break; }

                    $ext      = pathinfo($files['name'][$idx], PATHINFO_EXTENSION);
                    $filename = 'property_' . time() . '_' . $idx . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
                    if (move_uploaded_file($tmpName, $uploadDir . $filename)) {
                        $imageUrls[] = URLROOT . '/uploads/properties/' . $filename;
                    }
                }
            }

            if ($error === '' && ($title === '' || $city === '' || $state === '' || $price <= 0)) {
                $error = 'Title, city, state and a valid price are required.';
            } elseif ($error === '' && $description === '') {
                $error = 'Please provide a description.';
            } elseif ($error === '') {
                $this->hostModel->updateProperty($propertyId, (int)$_SESSION['user_id'], [
                    'title'          => $title,
                    'description'    => $description,
                    'price'          => $price,
                    'city'           => $city,
                    'state'          => $state,
                    'country'        => $country,
                    'pincode'        => $pincode,
                    'property_type'  => $propertyType,
                    'listing_status' => $listingStatus,
                    'beds'           => $beds,
                    'baths'          => $baths,
                    'area_sqft'      => $areaSqft,
                    'amenities'      => $amenities,
                    'image_url'      => $imageUrls[0] ?? '',
                    'image_urls'     => $imageUrls,
                ]);
                $success  = 'Property updated successfully!';
                $property = $this->hostModel->getPropertyById($propertyId, (int)$_SESSION['user_id']); // fresh data
            }
        }

        $this->render('host/edit-property.php', [
            'pageTitle' => 'Edit Property | RealSpace',
            'bodyClass' => '',
            'pageData'  => [
                'property' => $property,
                'error'    => $error,
                'success'  => $success,
            ],
        ]);
    }


    // AJAX: Property ki ek image delete karo //
    public function deleteImage(): void
    {
        $this->requireApprovedHost();
        header('Content-Type: application/json');

        $imageId = (int)($_POST['image_id'] ?? 0);
        if ($imageId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid image ID.']);
            exit;
        }

        $ok = $this->hostModel->deletePropertyImage($imageId, (int)$_SESSION['user_id']);
        echo json_encode(['success' => $ok, 'message' => $ok ? 'Image deleted.' : 'Not found or not authorised.']);
        exit;
    }

    /** AJAX: Kisi image ko primary set karo */
    public function setPrimary(): void
    {
        $this->requireApprovedHost();
        header('Content-Type: application/json');

        $imageId    = (int)($_POST['image_id']    ?? 0);
        $propertyId = (int)($_POST['property_id'] ?? 0);
        if ($imageId <= 0 || $propertyId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid parameters.']);
            exit;
        }

        $ok = $this->hostModel->setPrimaryImage($imageId, $propertyId, (int)$_SESSION['user_id']);
        echo json_encode(['success' => $ok, 'message' => $ok ? 'Primary image updated.' : 'Not found or not authorised.']);
        exit;
    }

    public function dashboard(): void
    {
        $this->requireApprovedHost();

        $hostId   = (int)$_SESSION['user_id'];
        $bookings = $this->hostModel->getHostEarnings($hostId);

        $totalEarned    = 0;
        $confirmedCount = 0;
        $pendingCount   = 0;
        $cancelledCount = 0;

        foreach ($bookings as $b) {
            if (in_array($b['status'], ['confirmed', 'completed'], true)) {
                $totalEarned += (float)$b['total_amount'];
                $confirmedCount++;
            }
            if ($b['status'] === 'pending')   $pendingCount++;
            if ($b['status'] === 'cancelled') $cancelledCount++;
        }

        $properties   = $this->hostModel->getMyProperties($hostId);
        $recentBookings = array_slice($bookings, 0, 5);

        $this->render('host/dashboard.php', [
            'pageTitle' => 'Host Dashboard | RealSpace',
            'bodyClass' => '',
            'pageData'  => [
                'host_name'      => $_SESSION['user_name'] ?? 'Host',
                'total_earned'   => $totalEarned,
                'total_bookings' => count($bookings),
                'confirmed'      => $confirmedCount,
                'pending'        => $pendingCount,
                'cancelled'      => $cancelledCount,
                'properties'     => $properties,
                'recent_bookings'=> $recentBookings,
            ],
        ]);
    }

    public function myEarnings(): void
    {
        $this->requireApprovedHost();

        $bookings = $this->hostModel->getHostEarnings((int)$_SESSION['user_id']);

        $totalEarned    = 0;
        $totalBookings  = count($bookings);
        $confirmedCount = 0;
        $pendingCount   = 0;
        foreach ($bookings as $booking) {
            if (in_array($booking['status'], ['confirmed', 'completed'], true)) {
                $totalEarned += (float)$booking['total_amount'];
                $confirmedCount++;
            }
            if ($booking['status'] === 'pending') {
                $pendingCount++;
            }
        }

        $this->render('host/my-earnings.php', [
            'pageTitle' => 'My Earnings | RealSpace',
            'bodyClass' => '',
            'pageData'  => [
                'bookings'       => $bookings,
                'total_earned'   => $totalEarned,
                'total_bookings' => $totalBookings,
                'confirmed'      => $confirmedCount,
                'pending'        => $pendingCount,
            ],
        ]);
    }

    public function myBookings(): void
    {
        $this->requireApprovedHost();

        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_action'])) {
            $bookingId = (int)($_POST['booking_id'] ?? 0);
            $action = (string)($_POST['booking_action'] ?? '');

            if ($bookingId > 0 && $action === 'approve') {
                $guest = $this->hostModel->getGuestDetailsByBooking((int)$_SESSION['user_id'], $bookingId);
                $done  = $this->hostModel->approveBookingRequest((int)$_SESSION['user_id'], $bookingId);
                if ($done) {
                    $message = 'Booking request approved. The booking is now confirmed.';
                    if ($guest) {
                        $guest['booking_id'] = $bookingId;
                        (new HostMailer())->sendBookingApprovedMail(
                            (string)($guest['guest_email'] ?? ''),
                            (string)($guest['guest_name']  ?? ''),
                            $guest
                        );
                    }
                } else {
                    $message = 'Could not approve booking request.';
                }
            } elseif ($bookingId > 0 && $action === 'reject') {
                $done = $this->hostModel->rejectBookingRequest((int)$_SESSION['user_id'], $bookingId);
                $message = $done ? 'Booking request rejected.' : 'Could not reject booking request.';
            } elseif ($bookingId > 0 && $action === 'cancel') {
                $guest = $this->hostModel->getGuestDetailsByBooking((int)$_SESSION['user_id'], $bookingId);
                $done  = $this->hostModel->cancelBookingByHost((int)$_SESSION['user_id'], $bookingId);
                if ($done) {
                    if ($guest) {
                        $guest['booking_id'] = $bookingId;
                        (new HostMailer())->sendBookingCancelledMail(
                            (string)($guest['guest_email'] ?? ''),
                            (string)($guest['guest_name']  ?? ''),
                            $guest
                        );
                    }
                    header('Location: ' . URLROOT . '/index.php?module=host&page=refund&booking_id=' . $bookingId);
                    exit;
                }
                $message = 'Could not cancel booking.';
            }
        }

        $bookings = $this->hostModel->getHostEarnings((int)$_SESSION['user_id']);

        $this->render('host/my-bookings.php', [
            'pageTitle' => 'My Bookings | RealSpace',
            'bodyClass' => '',
            'pageData'  => [
                'bookings' => $bookings,
                'message'  => $message,
            ],
        ]);
    }

    public function refund(): void
    {
        $this->requireApprovedHost();

        $bookingId = (int)($_GET['booking_id'] ?? 0);
        if (!$bookingId) {
            header('Location: ' . URLROOT . '/index.php?module=host&page=my-bookings');
            exit;
        }

        $data = $this->hostModel->getBookingPaymentDetails((int)$_SESSION['user_id'], $bookingId);
        if (!$data) {
            header('Location: ' . URLROOT . '/index.php?module=host&page=my-bookings');
            exit;
        }

        $refund  = $this->hostModel->getRefundByBooking($bookingId);
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$refund) {
            $paymentId = (int)($data['payment_id'] ?? 0);
            $amount    = (float)($data['paid_amount'] ?? $data['total_amount']);
            $done = $this->hostModel->processRefund($bookingId, $paymentId, $amount);
            if ($done) {
                $refund  = $this->hostModel->getRefundByBooking($bookingId);
                $message = 'Refund processed successfully!';
            } else {
                $message = 'Refund already processed or failed.';
            }
        }

        $this->render('host/refund.php', [
            'pageTitle' => 'Process Refund | RealSpace',
            'bodyClass' => '',
            'pageData'  => [
                'booking' => $data,
                'refund'  => $refund,
                'message' => $message,
            ],
        ]);
    }

    public function myGuests(): void
    {
        $this->requireApprovedHost();

        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_action'])) {
            $bookingId = (int)($_POST['booking_id'] ?? 0);
            $action = (string)($_POST['booking_action'] ?? '');
            if ($bookingId > 0 && $action === 'approve') {
                $done = $this->hostModel->approveBookingRequest((int)$_SESSION['user_id'], $bookingId);
                $message = $done ? 'Booking request approved. The booking is now confirmed.' : 'Could not approve booking request.';
            } elseif ($bookingId > 0 && $action === 'reject') {
                $done = $this->hostModel->rejectBookingRequest((int)$_SESSION['user_id'], $bookingId);
                $message = $done ? 'Booking request rejected.' : 'Could not reject booking request.';
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guest_action'])) {
            $guestId = (int)($_POST['guest_id'] ?? 0);
            $action  = $_POST['guest_action'] === 'block' ? 1 : 0;
            if ($guestId > 0) {
                $this->hostModel->toggleGuestBlock($guestId, $action);
                $message = $action ? 'Guest blocked successfully.' : 'Guest unblocked successfully.';
            }
        }

        $guests = $this->hostModel->getHostGuests((int)$_SESSION['user_id']);
        $bookingRequests = $this->hostModel->getHostBookingRequests((int)$_SESSION['user_id']);

        $this->render('host/my-guests.php', [
            'pageTitle' => 'My Guests | RealSpace',
            'bodyClass' => '',
            'pageData'  => [
                'guests'           => $guests,
                'booking_requests' => $bookingRequests,
                'message'          => $message,
            ],
        ]);
    }

    // REMOVE PROPERTY
    public function removeProperty(): void
    {
        $this->requireApprovedHost();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/index.php?module=host&page=my-properties');
            exit;
        }

        $propertyId = (int)($_POST['property_id'] ?? 0);
        $hostId     = (int)$_SESSION['user_id'];

        if ($propertyId <= 0) {
            header('Location: ' . URLROOT . '/index.php?module=host&page=my-properties&error=Invalid+property');
            exit;
        }

        $done = $this->hostModel->removeProperty($propertyId, $hostId);

        if ($done) {
            header('Location: ' . URLROOT . '/index.php?module=host&page=my-properties&removed=1');
        } else {
            header('Location: ' . URLROOT . '/index.php?module=host&page=my-properties&error=Could+not+remove+property');
        }
        exit;
    }

    private function requireApprovedHost(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=login');
            exit;
        }

        $hostStatus = $this->hostModel->getHostStatus((int)$_SESSION['user_id']);
        $_SESSION['host_status'] = $hostStatus;

        if ($hostStatus !== 'approved') {
            header('Location: ' . URLROOT . '/index.php?module=host&page=become-host');
            exit;
        }
    }

    // MY PROFILE
    public function myProfile(): void
    {
        $this->requireApprovedHost();
        $userId  = (int)$_SESSION['user_id'];
        $error   = '';
        $success = '';

        $profile = $this->hostModel->getAgentProfile($userId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = trim($_POST['name']      ?? '');
            $phone    = trim($_POST['phone']     ?? '');
            $bio      = trim($_POST['bio']       ?? '');
            $title    = trim($_POST['title']     ?? 'Real Estate Agent');
            $photoUrl = trim($_POST['photo_url'] ?? $profile['avatar_url'] ?? $profile['photo_url'] ?? '');

            // File upload handle karo
            if (!empty($_FILES['photo_file']['name'])) {
                $file     = $_FILES['photo_file'];
                $allowed  = ['image/jpeg', 'image/png', 'image/webp'];
                $maxSize  = 2 * 1024 * 1024; // 2MB

                if (!in_array($file['type'], $allowed)) {
                    $error = 'Only JPG, PNG or WEBP images are allowed.';
                } elseif ($file['size'] > $maxSize) {
                    $error = 'Photo must be smaller than 2MB.';
                } else {
                    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                    $uploadDir = __DIR__ . '/../../../public/uploads/avatars/';
                    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                        $error = 'Could not prepare photo upload directory.';
                    }
                    $uploadPath = $uploadDir . $filename;

                    if ($error === '' && move_uploaded_file($file['tmp_name'], $uploadPath)) {
                        $photoUrl = URLROOT . '/uploads/avatars/' . $filename;
                    } elseif ($error === '') {
                        $error = 'Photo upload failed. Please try again.';
                    }
                }
            }

            if ($name === '') {
                $error = 'Name is required.';
            }

            if ($error === '') {
                $this->hostModel->updateAgentProfile($userId, [
                    'name'      => $name,
                    'phone'     => $phone,
                    'bio'       => $bio,
                    'title'     => $title,
                    'avatar_url' => $photoUrl,
                    'photo_url' => $photoUrl,
                ]);
                $_SESSION['user_name'] = $name;
                $_SESSION['user_avatar'] = $photoUrl;
                $success = 'Profile updated successfully!';
                $profile = $this->hostModel->getAgentProfile($userId);
            }
        }

        $this->render('host/my-profile.php', [
            'pageTitle' => 'My Profile | RealSpace',
            'bodyClass' => '',
            'pageData'  => [
                'profile' => $profile,
                'error'   => $error,
                'success' => $success,
            ],
        ]);
    }

    private function render(string $view, array $data = []): void
    {
        $data['assetBase'] = URLROOT . '/assets';
        $data['imageBase'] = URLROOT . '/assets/images/user';
        $data['viewPath']  = __DIR__ . '/../../views/' . $view;

        if (!file_exists($data['viewPath'])) {
            die('View not found: ' . $data['viewPath']);
        }

        extract($data);
        require __DIR__ . '/../../views/layouts/host.php';
    }
}
