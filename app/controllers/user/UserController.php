<?php
declare(strict_types=1);

require_once __DIR__ . '/../../models/user/HomeModel.php';
require_once __DIR__ . '/../../models/user/PropertyModel.php';
require_once __DIR__ . '/../../models/user/UserAuthModel.php';
require_once __DIR__ . '/../../models/user/BookingModel.php';
require_once __DIR__ . '/../../services/HostMailer.php';

class UserController
{
    private HomeModel $homeModel;
    private PropertyModel $propertyModel;
    private UserAuthModel $userAuthModel;
    private BookingModel $bookingModel;

    public function __construct()
    {
        $this->homeModel      = new HomeModel();
        $this->propertyModel  = new PropertyModel();
        $this->userAuthModel  = new UserAuthModel();
        $this->bookingModel   = new BookingModel();
    }

    // HOME PAGE
    public function index(): void
    {
        // Session mein host_status refresh karo
        if (!empty($_SESSION['user_id'])) {
            $user = $this->userAuthModel->findById((int)$_SESSION['user_id']);
            if ($user) {
                $_SESSION['host_status'] = $user['host_status'] ?? '';
                $_SESSION['user_avatar'] = $user['avatar_url'] ?? '';
            }
        }

        $data = [
            'pageTitle'        => 'RealSpace | Discover Premium Stays',
            'sliderImages'     => $this->safeCall(fn() => $this->propertyModel->getSliderImages(3),    []),
            'recentProperties' => $this->safeCall(fn() => $this->propertyModel->getRecentProperties(12), []),
            'destinations'     => $this->safeCall(fn() => $this->propertyModel->getDestinations(4),     []),
            'homeStats'        => $this->safeCall(fn() => $this->propertyModel->getHomeStats(),          ['properties'=>0,'locations'=>0,'hosts'=>0]),
        ];

        $this->render('user/index.php', $data);
    }

    // DYNAMIC PAGES
    public function page(string $page = 'index'): void
    {
        $allowedPages = [
            'index', 'about', 'contact', 'agents', 'agent-detail',
            'grid-listing', 'pricing', 'property-detail',
            'login', 'register', '404','forgot-password', 'reset-password', 
        ];

        if (!in_array($page, $allowedPages, true)) {
            $page = '404';
        }

        $pageTitles = [
            'about'           => 'About Us | RealSpace',
            'contact'         => 'Contact Us | RealSpace',
            'agents'          => 'Our Agents | RealSpace',
            'agent-detail'    => 'Agent Profile | RealSpace',
            'grid-listing'    => 'Browse Properties | RealSpace',
            'pricing'         => 'Pricing Plans | RealSpace',
            'property-detail' => 'Property Detail | RealSpace',
            'login'           => 'Login | RealSpace',
            'register'        => 'Register | RealSpace',
            '404'             => 'Page Not Found | RealSpace',
        ];

        $data = [
            'pageTitle' => $pageTitles[$page] ?? 'RealSpace | Premium Real Estate',
            'pageData'  => [],
            'db_error'  => '',
        ];

        switch ($page) {
            case 'grid-listing':
                $filters = [
                    'location'  => trim($_GET['location']  ?? ''),
                    'check_in'  => trim($_GET['check_in']  ?? ''),
                    'check_out' => trim($_GET['check_out'] ?? ''),
                    'guests'    => trim($_GET['guests']    ?? ''),
                    'type'      => trim($_GET['type']       ?? ''),
                    'status'    => trim($_GET['status']     ?? ''),
                    'min_price' => trim($_GET['min_price']  ?? ''),
                    'max_price' => trim($_GET['max_price']  ?? ''),
                    'beds'      => trim($_GET['beds']       ?? ''),
                    'search'    => trim($_GET['search']     ?? ''),
                    'sort'      => trim($_GET['sort']       ?? ''),
                    'page'      => (int) ($_GET['p']        ?? 1),
                    'per_page'  => 9,
                ];
                try {
                    $listing = $this->propertyModel->listing($filters);
                    $listing['properties'] = $this->propertyModel->markWishlistFlags(
                        $listing['properties'] ?? [],
                        (int)($_SESSION['user_id'] ?? 0)
                    );
                    $data['pageData'] = [
                        'listing'   => $listing,
                        'locations' => $this->propertyModel->locationOptions(),
                        'types'     => $this->propertyModel->typeOptions(),
                        'filters'   => $filters,
                    ];
                } catch (Throwable $e) {
                    $data['pageData'] = [
                        'listing'   => ['properties'=>[],'total'=>0,'total_pages'=>0,'page'=>1],
                        'locations' => [],
                        'types'     => [],
                        'filters'   => $filters,
                        'db_error'  => $e->getMessage(),
                    ];
                }
                break;

            case 'property-detail':
                $id = (int) ($_GET['id'] ?? 0);
                try {
                    $property = $id ? $this->propertyModel->detail($id) : null;
                    $data['pageData'] = $property ?? [];
                    if (!$property) {
                        $data['pageTitle'] = 'Property Not Found | RealSpace';
                    } else {
                        $data['pageTitle'] = htmlspecialchars($property['title'], ENT_QUOTES) . ' | RealSpace';
                        // Booked date ranges fetch karo
                        $data['pageData']['booked_ranges'] = $this->bookingModel->getBookedRanges($id);
                        $data['pageData']['is_wishlisted'] = $this->propertyModel->isWishlisted(
                            (int)($_SESSION['user_id'] ?? 0),
                            $id
                        );
                    }
                } catch (Throwable $e) {
                    die('<div style="font-family:monospace;padding:2rem;background:#fee;border:1px solid red;margin:5rem 2rem;border-radius:8px">
                        <h3>Property Detail Error</h3>
                        <p><strong>' . htmlspecialchars($e->getMessage(), ENT_QUOTES) . '</strong></p>
                        <pre>' . htmlspecialchars($e->getTraceAsString(), ENT_QUOTES) . '</pre>
                    </div>');
                }
                break;

            case 'agents':
                $search = trim($_GET['search'] ?? '');
                try {
                    $data['pageData'] = [
                        'agents'   => $this->propertyModel->agents($search),
                        'search'   => $search,
                        'db_error' => '',
                    ];
                } catch (Throwable $e) {
                    $data['pageData'] = ['agents' => [], 'search' => $search, 'db_error' => $e->getMessage()];
                }
                break;

            case 'agent-detail':
                $agentId = (int) ($_GET['id'] ?? 0);
                try {
                    $agent = $agentId ? $this->propertyModel->agentDetail($agentId) : null;
                    $data['pageData'] = $agent ?? [];
                    if ($agent) {
                        $data['pageTitle'] = htmlspecialchars($agent['name'], ENT_QUOTES) . ' | RealSpace';
                    }
                } catch (Throwable $e) {
                    $data['pageData'] = [];
                    $data['db_error'] = $e->getMessage();
                }
                break;

            case 'about':
                try {
                    $data['pageData'] = ['stats' => $this->propertyModel->getHomeStats()];
                } catch (Throwable $e) {
                    $data['pageData'] = ['stats' => ['properties'=>0,'locations'=>0,'hosts'=>0]];
                }
                break;

            default:
                $data['pageData'] = [];
                break;
        }

        $this->render("user/{$page}.php", $data);
    }

    // REGISTER
    public function register(): void
    {
        $error   = '';
        $success = '';
        $formData = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'gender' => trim((string) ($_POST['gender'] ?? '')),
            'date_of_birth' => trim((string) ($_POST['date_of_birth'] ?? '')),
            'id_proof_type' => trim((string) ($_POST['id_proof_type'] ?? '')),
            'id_proof_number' => trim((string) ($_POST['id_proof_number'] ?? '')),
            'address_line' => trim((string) ($_POST['address_line'] ?? '')),
            'city' => trim((string) ($_POST['city'] ?? '')),
            'state' => trim((string) ($_POST['state'] ?? '')),
            'country' => trim((string) ($_POST['country'] ?? 'India')),
            'pincode' => trim((string) ($_POST['pincode'] ?? '')),
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = $formData['name'];
            $email    = $formData['email'];
            $password = trim((string) ($_POST['password'] ?? ''));
            $phone    = $formData['phone'];
            $uploadedIdImage = '';
            $uploadedAvatar = '';

            if (
                $name === '' || $email === '' || $password === '' || $phone === ''
                || $formData['gender'] === '' || $formData['date_of_birth'] === ''
                || $formData['id_proof_type'] === '' || $formData['id_proof_number'] === ''
                || $formData['address_line'] === '' || $formData['city'] === ''
                || $formData['state'] === '' || $formData['country'] === '' || $formData['pincode'] === ''
            ) {
                $error = 'Please fill all required guest details.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (!preg_match('/^[0-9+\s\-]{8,15}$/', $phone)) {
                $error = 'Please enter a valid mobile number.';
            } elseif (!in_array($formData['gender'], ['male', 'female', 'other'], true)) {
                $error = 'Please select a valid gender.';
            } elseif (!$this->isValidDateOfBirth($formData['date_of_birth'])) {
                $error = 'Please enter a valid date of birth.';
            } elseif (!in_array($formData['id_proof_type'], ['aadhaar', 'passport', 'driving_license', 'voter_id'], true)) {
                $error = 'Please select a valid ID proof type.';
            } elseif (!preg_match('/^[A-Za-z0-9\-\/]{4,30}$/', $formData['id_proof_number'])) {
                $error = 'Please enter a valid ID proof number.';
            } elseif (!preg_match('/^[0-9]{4,10}$/', $formData['pincode'])) {
                $error = 'Please enter a valid pincode.';
            } elseif (strlen($password) < 8) {
                $error = 'Password must be at least 8 characters.';
            } elseif ($this->userAuthModel->emailExists($email)) {
                $error = 'This email is already registered. Please login.';
            } elseif (!isset($_FILES['id_proof_image']) || ($_FILES['id_proof_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                $error = 'ID proof image is required.';
            } else {
                $upload = $this->storeGuestIdProof($_FILES['id_proof_image']);
                if (!$upload['success']) {
                    $error = $upload['message'];
                } else {
                    $uploadedIdImage = $upload['path'];
                }

                if ($error === '' && isset($_FILES['profile_photo']) && ($_FILES['profile_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    if (($_FILES['profile_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                        $error = 'Profile photo upload failed. Please try again.';
                    } else {
                        $avatarUpload = $this->storeProfilePhoto($_FILES['profile_photo']);
                        if (!$avatarUpload['success']) {
                            $error = $avatarUpload['message'];
                        } else {
                            $uploadedAvatar = URLROOT . '/' . ltrim($avatarUpload['path'], '/');
                        }
                    }
                }
            }

            if ($error === '') {
                $newUserId  = $this->userAuthModel->register([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'avatar_url' => $uploadedAvatar,
                    'phone' => $phone,
                    'gender' => $formData['gender'],
                    'date_of_birth' => $formData['date_of_birth'],
                    'id_proof_type' => $formData['id_proof_type'],
                    'id_proof_number' => $formData['id_proof_number'],
                    'id_proof_image' => $uploadedIdImage,
                    'address_line' => $formData['address_line'],
                    'city' => $formData['city'],
                    'state' => $formData['state'],
                    'country' => $formData['country'],
                    'pincode' => $formData['pincode'],
                ]);
                $isHostFlow = !empty($_POST['is_host_flow']) || (isset($_GET['host']) && $_GET['host'] === '1');

                if ($newUserId > 0) {
                    (new HostMailer())->sendWelcomeMail($email, $name, $isHostFlow);
                }

                $redirect = URLROOT . '/index.php?module=user&page=login&registered=1';
                if ($isHostFlow) {
                    $redirect .= '&host=1';
                }
                header('Location: ' . $redirect);
                exit;
            }
        }

        $data = [
            'pageTitle'  => 'Register | RealSpace',
            'bodyClass'  => 'auth-page',
            'tab'        => 'register',
            'error'      => $error,
            'success'    => $success,
            'isHostFlow' => isset($_GET['host']) && $_GET['host'] === '1',
            'formData'   => $formData,
        ];
        $this->render('user/login.php', $data);
    }

    // LOGIN
   public function login(): void
{
    $captchaData = !empty($_GET['captcha_refresh'])
        ? $this->refreshLoginCaptcha()
        : $this->ensureLoginCaptcha();
    $redirect = $this->propertyRedirectFromRequest();

    if (!empty($_SESSION['user_id'])) {
        if ($redirect !== '') {
            header('Location: ' . $redirect);
        } else {
            header('Location: ' . user_page_url('home'));
        }
        exit;
    }

    $error   = '';
    $success = '';

    if (isset($_GET['registered'])) {
        $success = 'Account created successfully! Please login.';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $captcha  = trim((string) ($_POST['captcha_answer'] ?? ''));

        if ($email === '' || $password === '') {
            $error = 'Email and password are required.';
        } elseif ($captcha === '') {
            $error = 'Please solve the captcha.';
        } elseif (!$this->validateLoginCaptcha($captcha)) {
            $error = 'Captcha answer is incorrect. Please try again.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $user = $this->userAuthModel->findByEmail($email);
            if ($user === null || !$this->userAuthModel->verifyPassword($password, $user['password_hash'])) {
                $_SESSION['flash_toast'] = [
                    'type' => 'error',
                    'message' => 'Invalid email or password. Please try again.',
                ];
                header('Location: ' . user_page_url('home', ['login_error' => 1]));
                exit;
            } elseif ((bool)$user['is_blocked']) {
                $_SESSION['flash_toast'] = [
                    'type' => 'error',
                    'message' => 'Your account is blocked. Please contact support.',
                ];
                header('Location: ' . user_page_url('home', ['login_error' => 'blocked']));
                exit;
            } else {
                $_SESSION['user_id']    = $user['user_id'];
                $_SESSION['user_name']  = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_avatar'] = $user['avatar_url'] ?? '';

                $dbHostStatus = ($user['host_status'] !== null && $user['host_status'] !== '') ? $user['host_status'] : '';
                $_SESSION['host_status'] = $dbHostStatus;

                if (!empty($_GET['host']) && $redirect === '') {
                    header('Location: ' . URLROOT . '/index.php?module=host&page=become-host');
                    exit;
                }

                // approved host seedha dashboard pe
                $redirect = $this->propertyRedirectFromRequest();
                $_SESSION['flash_toast'] = [
                    'type' => 'success',
                    'message' => 'Login successful.',
                ];
                if ($dbHostStatus === 'approved') {
                    unset($_SESSION['after_login_redirect']);
                    unset($_SESSION['login_captcha_code']);
                    header('Location: ' . URLROOT . '/index.php?module=host&page=dashboard');
                } elseif ($redirect !== '') {
                    unset($_SESSION['after_login_redirect']);
                    unset($_SESSION['login_captcha_code']);
                    header('Location: ' . $redirect);
                } else {
                    unset($_SESSION['login_captcha_code']);
                    header('Location: ' . user_page_url('home'));
                }
                exit;
            }
        }

        $captchaData = $this->refreshLoginCaptcha();
    }

    $data = [
        'pageTitle'  => 'Login | RealSpace',
        'bodyClass'  => 'auth-page',
        'tab'        => 'login',
        'error'      => $error,
        'success'    => $success,
        'isHostFlow' => isset($_GET['host']) && $_GET['host'] === '1',
        'redirect'   => $redirect,
        'captchaImage' => $captchaData['image'],
    ];
    $this->render('user/login.php', $data);
}

    // BOOKING
    public function booking(): void
    {
        if (empty($_SESSION['user_id'])) {
            $propertyId = (int)($_GET['id'] ?? 0);
            $propertyUrl = URLROOT . '/index.php?module=user&page=property-detail&id=' . $propertyId;
            if ($propertyId > 0) {
                $_SESSION['after_login_redirect'] = $propertyUrl;
            }
            header('Location: ' . URLROOT . '/index.php?module=user&page=login&redirect=' . urlencode($propertyUrl));
            exit;
        }

        $propId = (int)($_GET['id'] ?? 0);
        if (!$propId) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=grid-listing');
            exit;
        }

        $property = $this->propertyModel->detail($propId);
        if (!$property) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=grid-listing');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $checkIn     = trim($_POST['check_in']     ?? '');
            $checkOut    = trim($_POST['check_out']    ?? '');
            $totalAmount = (float)($_POST['total_amount'] ?? 0);

            if (!$checkIn || !$checkOut) {
                $error = 'Please select check-in and check-out dates.';
            } elseif ($checkIn >= $checkOut) {
                $error = 'Check-out must be after check-in.';
            } elseif ($totalAmount <= 0) {
                $error = 'Invalid total amount.';
            } elseif ($this->bookingModel->isPropertyBooked($propId, $checkIn, $checkOut)) {
                $error = 'This property is already booked for the selected dates.';
            } else {
                $bookingId = $this->bookingModel->createBooking(
                    (int)$_SESSION['user_id'], $propId, $checkIn, $checkOut, $totalAmount
                );
                header('Location: ' . URLROOT . '/index.php?module=user&page=payment&booking_id=' . $bookingId);
                exit;
            }
        }

        $propSummary = [
            'property_id'     => $property['id'] ?? $propId,
            'title'           => $property['title'] ?? '',
            'price_per_night' => $property['price_raw'] ?? 0,
            'location'        => $property['location'] ?? '',
            'image_url'       => $property['images'][0] ?? '',
        ];

        $this->render('user/booking.php', [
            'pageTitle' => 'Book Property | RealSpace',
            'bodyClass' => '',
            'pageData'  => ['property' => $propSummary, 'error' => $error],
        ]);
    }
    // PAYMENT
    public function payment(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=login');
            exit;
        }

        $bookingId = (int)($_GET['booking_id'] ?? 0);
        if (!$bookingId) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=grid-listing');
            exit;
        }

        $booking = $this->bookingModel->getBookingById($bookingId);
        if (!$booking || (int)$booking['guest_id'] !== (int)$_SESSION['user_id']) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=grid-listing');
            exit;
        }

        if (($booking['status'] ?? '') === 'confirmed' || ($booking['status'] ?? '') === 'cancelled' || ($booking['status'] ?? '') === 'completed') {
            header('Location: ' . URLROOT . '/index.php?module=user&page=booking-confirmation&booking_id=' . $bookingId);
            exit;
        }

        // Agar payment already ho chuki hai toh dobara payment page mat dikhao
        $existingPayment = $this->bookingModel->getPaymentByBooking($bookingId);
        if ($existingPayment) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=booking-confirmation&booking_id=' . $bookingId);
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $method  = $_POST['method'] ?? 'card';
            $details = [];
            if ($method === 'card') {
                $details = [
                    'card_name'   => trim($_POST['card_name']   ?? ''),
                    'card_number' => trim($_POST['card_number'] ?? ''),
                    'card_expiry' => trim($_POST['expiry']      ?? ''),
                ];
            } else {
                $details = ['upi_id' => trim($_POST['upi_id'] ?? '')];
            }
            $this->bookingModel->createPayment($bookingId, (int)$_SESSION['user_id'], (float)$booking['total_amount'], $method, $details);
            // Status 'pending' rahegi — host approve karega tab confirmed hogi
            header('Location: ' . URLROOT . '/index.php?module=user&page=booking-confirmation&booking_id=' . $bookingId);
            exit;
        }

        $this->render('user/payment.php', [
            'pageTitle' => 'Payment | RealSpace',
            'bodyClass' => '',
            'pageData'  => ['booking' => $booking, 'error' => $error],
        ]);
    }

    
    // BOOKING CONFIRMATION
    public function bookingConfirmation(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=login');
            exit;
        }

        $bookingId = (int)($_GET['booking_id'] ?? 0);
        $booking   = $bookingId ? $this->bookingModel->getBookingById($bookingId) : null;

        $this->render('user/booking-confirmation.php', [
            'pageTitle' => 'Booking Confirmed | RealSpace',
            'bodyClass' => '',
            'pageData'  => ['booking' => $booking ?? []],
        ]);
    }

    // MY BOOKINGS
    public function myBookings(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=login');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];

        // Auto-complete happens inside getUserBookings()
        $bookings = $this->bookingModel->getUserBookings($userId);

        $this->render('user/my-bookings.php', [
            'pageTitle' => 'My Bookings | RealSpace',
            'bodyClass' => '',
            'pageData'  => ['bookings' => $bookings],
        ]);
    }

    // CANCEL BOOKING
    public function wishlist(): void
    {
        if (empty($_SESSION['user_id'])) {
            $redirect = URLROOT . '/index.php?module=user&page=wishlist';
            $_SESSION['after_login_redirect'] = $redirect;
            header('Location: ' . URLROOT . '/index.php?module=user&page=login&redirect=' . urlencode($redirect));
            exit;
        }

        $properties = $this->propertyModel->wishlistProperties((int)$_SESSION['user_id']);

        $this->render('user/wishlist.php', [
            'pageTitle' => 'My Wishlist | RealSpace',
            'bodyClass' => '',
            'pageData'  => ['properties' => $properties],
        ]);
    }

    public function myProfile(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . user_page_url('login'));
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $error = '';
        $success = '';
        $profile = $this->userAuthModel->findById($userId);

        if ($profile === null) {
            header('Location: ' . user_page_url('home'));
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'name' => trim((string) ($_POST['name'] ?? '')),
                'email' => trim((string) ($_POST['email'] ?? '')),
                'phone' => trim((string) ($_POST['phone'] ?? '')),
                'gender' => trim((string) ($_POST['gender'] ?? '')),
                'date_of_birth' => trim((string) ($_POST['date_of_birth'] ?? '')),
                'id_proof_type' => trim((string) ($_POST['id_proof_type'] ?? '')),
                'id_proof_number' => trim((string) ($_POST['id_proof_number'] ?? '')),
                'address_line' => trim((string) ($_POST['address_line'] ?? '')),
                'city' => trim((string) ($_POST['city'] ?? '')),
                'state' => trim((string) ($_POST['state'] ?? '')),
                'country' => trim((string) ($_POST['country'] ?? 'India')),
                'pincode' => trim((string) ($_POST['pincode'] ?? '')),
            ];
            $avatarUrl = trim((string) ($_POST['avatar_url'] ?? ($profile['avatar_url'] ?? '')));
            $idProofImage = trim((string) ($_POST['current_id_proof_image'] ?? ($profile['id_proof_image'] ?? '')));

            if (
                $formData['name'] === '' || $formData['email'] === '' || $formData['phone'] === ''
                || $formData['gender'] === '' || $formData['date_of_birth'] === ''
                || $formData['id_proof_type'] === '' || $formData['id_proof_number'] === ''
                || $formData['address_line'] === '' || $formData['city'] === ''
                || $formData['state'] === '' || $formData['country'] === '' || $formData['pincode'] === ''
            ) {
                $error = 'Please fill all required guest details.';
            } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif ($this->userAuthModel->emailExistsForOther($formData['email'], $userId)) {
                $error = 'This email is already in use by another account.';
            } elseif (!preg_match('/^[0-9+\s\-]{8,15}$/', $formData['phone'])) {
                $error = 'Please enter a valid mobile number.';
            } elseif (!in_array($formData['gender'], ['male', 'female', 'other'], true)) {
                $error = 'Please select a valid gender.';
            } elseif (!$this->isValidDateOfBirth($formData['date_of_birth'])) {
                $error = 'Please enter a valid date of birth.';
            } elseif (!in_array($formData['id_proof_type'], ['aadhaar', 'passport', 'driving_license', 'voter_id'], true)) {
                $error = 'Please select a valid ID proof type.';
            } elseif (!preg_match('/^[A-Za-z0-9\-\/]{4,30}$/', $formData['id_proof_number'])) {
                $error = 'Please enter a valid ID proof number.';
            } elseif (!preg_match('/^[0-9]{4,10}$/', $formData['pincode'])) {
                $error = 'Please enter a valid pincode.';
            } elseif ($idProofImage === '' && (!isset($_FILES['id_proof_image']) || ($_FILES['id_proof_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK)) {
                $error = 'ID proof image is required.';
            }

            if ($error === '' && isset($_FILES['profile_photo']) && ($_FILES['profile_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                if (($_FILES['profile_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                    $error = 'Profile photo upload failed. Please try again.';
                } else {
                    $avatarUpload = $this->storeProfilePhoto($_FILES['profile_photo']);
                    if (!$avatarUpload['success']) {
                        $error = $avatarUpload['message'];
                    } else {
                        $avatarUrl = URLROOT . '/' . ltrim($avatarUpload['path'], '/');
                    }
                }
            }

            if ($error === '' && isset($_FILES['id_proof_image']) && ($_FILES['id_proof_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                if (($_FILES['id_proof_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                    $error = 'ID proof image upload failed. Please try again.';
                } else {
                    $idUpload = $this->storeGuestIdProof($_FILES['id_proof_image']);
                    if (!$idUpload['success']) {
                        $error = $idUpload['message'];
                    } else {
                        $idProofImage = $idUpload['path'];
                    }
                }
            }

            if ($error === '') {
                $this->userAuthModel->updateProfile($userId, [
                    'name' => $formData['name'],
                    'email' => $formData['email'],
                    'phone' => $formData['phone'],
                    'gender' => $formData['gender'],
                    'date_of_birth' => $formData['date_of_birth'],
                    'id_proof_type' => $formData['id_proof_type'],
                    'id_proof_number' => $formData['id_proof_number'],
                    'id_proof_image' => $idProofImage,
                    'address_line' => $formData['address_line'],
                    'city' => $formData['city'],
                    'state' => $formData['state'],
                    'country' => $formData['country'],
                    'pincode' => $formData['pincode'],
                    'avatar_url' => $avatarUrl,
                ]);
                $_SESSION['user_name'] = $formData['name'];
                $_SESSION['user_email'] = $formData['email'];
                $_SESSION['user_avatar'] = $avatarUrl;
                $success = 'Profile updated successfully!';
                $profile = $this->userAuthModel->findById($userId);
            } else {
                $profile = array_merge($profile, $formData, [
                    'avatar_url' => $avatarUrl,
                    'id_proof_image' => $idProofImage,
                ]);
            }
        }

        $this->render('user/my-profile.php', [
            'pageTitle' => 'My Profile | RealSpace',
            'bodyClass' => '',
            'pageData' => [
                'profile' => $profile,
                'error' => $error,
                'success' => $success,
            ],
        ]);
    }

    public function toggleWishlist(): void
    {
        $propertyId = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $returnTo = $this->wishlistReturnUrl((string)($_GET['return'] ?? $_POST['return'] ?? ''));

        if ($propertyId <= 0) {
            header('Location: ' . $returnTo);
            exit;
        }

        if (empty($_SESSION['user_id'])) {
            $toggleUrl = URLROOT . '/index.php?module=user&page=toggle-wishlist&id=' . $propertyId . '&return=' . urlencode($returnTo);
            $_SESSION['after_login_redirect'] = $toggleUrl;
            header('Location: ' . URLROOT . '/index.php?module=user&page=login&redirect=' . urlencode($toggleUrl));
            exit;
        }

        $saved = $this->propertyModel->toggleWishlist((int)$_SESSION['user_id'], $propertyId);
        $_SESSION['flash_toast'] = [
            'type' => 'success',
            'message' => $saved ? 'Property added to your wishlist.' : 'Property removed from your wishlist.',
        ];

        header('Location: ' . $returnTo);
        exit;
    }

    public function cancelBooking(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/index.php?module=user&page=my-bookings');
            exit;
        }

        $userId    = (int) $_SESSION['user_id'];
        $bookingId = (int) ($_POST['booking_id'] ?? 0);

        if ($bookingId <= 0) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=my-bookings&cancel_error=Invalid+booking');
            exit;
        }

        $done = $this->bookingModel->cancelBookingByUser($bookingId, $userId);

        if ($done) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=my-bookings&cancel_success=1');
        } else {
            header('Location: ' . URLROOT . '/index.php?module=user&page=my-bookings&cancel_error=Could+not+cancel+booking');
        }
        exit;
    }
    // SUBMIT REVIEW
    public function submitReview(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/index.php?module=user&page=my-bookings');
            exit;
        }

        $userId     = (int) $_SESSION['user_id'];
        $bookingId  = (int) ($_POST['booking_id']  ?? 0);
        $propertyId = (int) ($_POST['property_id'] ?? 0);
        $rating     = (int) ($_POST['rating']      ?? 0);
        $text       = trim((string) ($_POST['review_text'] ?? ''));

        if ($bookingId <= 0 || $propertyId <= 0 || $rating < 1 || $rating > 5 || $text === '') {
            header('Location: ' . URLROOT . '/index.php?module=user&page=my-bookings&review_error=Please+fill+all+fields+correctly');
            exit;
        }

        $saved = $this->bookingModel->submitReview($bookingId, $userId, $propertyId, $rating, $text);

        if ($saved) {
            header('Location: ' . URLROOT . '/index.php?module=user&page=my-bookings&review_success=1');
        } else {
            header('Location: ' . URLROOT . '/index.php?module=user&page=my-bookings&review_error=Could+not+submit+review.+You+may+have+already+reviewed+this+booking.');
        }
        exit;
    }

    // LOGOUT
    public function userLogout(): void
    {
        $_SESSION['user_id']     = null;
        $_SESSION['user_name']   = null;
        $_SESSION['user_email']  = null;
        $_SESSION['user_avatar'] = null;
        $_SESSION['host_status'] = null;
        session_destroy();
        header('Location: ' . user_page_url('home'));
        exit;
    }

    // FORGOT PASSWORD
public function forgotPassword(): void
{
    $error   = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $user = $this->userAuthModel->findByEmail($email);
            if ($user) {
                $token = bin2hex(random_bytes(32)); // secure random token
                $this->userAuthModel->savePasswordResetToken((int)$user['user_id'], $token);

                $resetLink = URLROOT . '/index.php?module=user&page=reset-password&token=' . $token;

                // Email bhejo (mail function)
               require_once __DIR__ . '/../../services/HostMailer.php';
                $mailer = new HostMailer();
                $mailer->sendPasswordResetMail(
                    ['email' => $email, 'name' => $user['name']],
            $resetLink
            );
            }
            // Security ke liye same message dikhao chahe email mile ya na mile
            $success = 'If this email is registered, a password reset link has been sent.';

           }
    }

    $this->render('user/forgot-password.php', [
        'pageTitle' => 'Forgot Password | RealSpace',
        'bodyClass' => 'auth-page',
        'error'     => $error,
        'success'   => $success,
    ]);
}

// RESET PASSWORD
    public function resetPassword(): void
{
    $token   = trim($_GET['token'] ?? '');
    $error   = '';
    $success = '';

    if (!$token) {
        header('Location: ' . URLROOT . '/index.php?module=user&page=login');
        exit;
    }

    $reset = $this->userAuthModel->findValidResetToken($token);
    if (!$reset) {
        $error = 'This link is invalid or has expired. Please try again.';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $reset) {
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm_password'] ?? '');

        if (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            $this->userAuthModel->updatePassword((int)$reset['user_id'], $password);
            $this->userAuthModel->markTokenUsed((int)$reset['id']);
            $success = 'Password changed successfully! You can now log in.';
            $reset   = null;
        }
    }

    $this->render('user/reset-password.php', [
        'pageTitle' => 'Reset Password | RealSpace',
        'bodyClass' => 'auth-page',
        'token'     => $token,
        'error'     => $error,
        'success'   => $success,
        'validToken' => $reset !== null,
    ]);
    }

    // RENDER HELPER
    private function render(string $view, array $data = []): void
    {
        $data['assetBase'] = URLROOT . '/assets';
        $data['imageBase'] = URLROOT . '/assets/images/user';
        $data['viewPath']  = __DIR__ . '/../../views/' . $view;

        if (!file_exists($data['viewPath'])) {
            die('View not found: ' . $data['viewPath']);
        }

        extract($data);
        require __DIR__ . '/../../views/layouts/user.php';
    }

    private function safeCall(callable $fn, mixed $fallback): mixed
    {
        try {
            return $fn();
        } catch (Throwable) {
            return $fallback;
        }
    }

    private function isValidDateOfBirth(string $date): bool
    {
        if ($date === '') {
            return false;
        }

        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return false;
        }

        $today = strtotime(date('Y-m-d'));
        $minimum = strtotime('-100 years', $today);
        $adultCutoff = strtotime('-18 years', $today);

        return $timestamp >= $minimum && $timestamp <= $adultCutoff;
    }

    private function storeGuestIdProof(array $file): array
    {
        $maxSize = 5 * 1024 * 1024;
        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxSize) {
            return ['success' => false, 'message' => 'ID proof image must be under 5MB.'];
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        $mimeType = '';
        if ($tmpName !== '' && function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mimeType = (string) finfo_file($finfo, $tmpName);
                finfo_close($finfo);
            }
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed[$mimeType])) {
            return ['success' => false, 'message' => 'Only JPG, PNG, or WEBP ID proof images are allowed.'];
        }

        $uploadDir = ROOTPATH . '/public/uploads/guest-ids/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            return ['success' => false, 'message' => 'Could not prepare ID upload directory.'];
        }

        $filename = 'guest_id_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mimeType];
        $destination = $uploadDir . $filename;

        if (!move_uploaded_file($tmpName, $destination)) {
            return ['success' => false, 'message' => 'Failed to upload ID proof image.'];
        }

        return ['success' => true, 'path' => 'uploads/guest-ids/' . $filename];
    }

    private function storeProfilePhoto(array $file): array
    {
        $maxSize = 2 * 1024 * 1024;
        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxSize) {
            return ['success' => false, 'message' => 'Profile photo must be under 2MB.'];
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        $mimeType = '';
        if ($tmpName !== '' && function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mimeType = (string) finfo_file($finfo, $tmpName);
                finfo_close($finfo);
            }
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed[$mimeType])) {
            return ['success' => false, 'message' => 'Only JPG, PNG, or WEBP profile photos are allowed.'];
        }

        $uploadDir = ROOTPATH . '/public/uploads/avatars/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            return ['success' => false, 'message' => 'Could not prepare profile photo upload directory.'];
        }

        $filename = 'avatar_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mimeType];
        $destination = $uploadDir . $filename;

        if (!move_uploaded_file($tmpName, $destination)) {
            return ['success' => false, 'message' => 'Failed to upload profile photo.'];
        }

        return ['success' => true, 'path' => 'uploads/avatars/' . $filename];
    }

    private function propertyRedirectFromRequest(): string
    {
        $propertyId = (int)($_POST['return_property_id'] ?? $_GET['return_property_id'] ?? 0);
        if ($propertyId > 0) {
            $redirect = URLROOT . '/index.php?module=user&page=property-detail&id=' . $propertyId;
            $_SESSION['after_login_redirect'] = $redirect;
            return $redirect;
        }

        $redirect = trim((string)($_POST['redirect'] ?? $_GET['redirect'] ?? ''));
        $safeRedirect = $this->safeLoginRedirect($redirect);
        if ($safeRedirect !== '') {
            $_SESSION['after_login_redirect'] = $safeRedirect;
            return $safeRedirect;
        }

        return '';
    }

    private function ensureLoginCaptcha(): array
    {
        if (empty($_SESSION['login_captcha_code'])) {
            return $this->refreshLoginCaptcha();
        }

        return $this->buildLoginCaptchaPayload((string) $_SESSION['login_captcha_code']);
    }

    private function refreshLoginCaptcha(): array
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 6; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        $_SESSION['login_captcha_code'] = $code;

        return $this->buildLoginCaptchaPayload($code);
    }

    private function validateLoginCaptcha(string $answer): bool
    {
        $expected = strtoupper((string) ($_SESSION['login_captcha_code'] ?? ''));
        $answer = strtoupper(trim($answer));

        return $expected !== '' && hash_equals($expected, $answer);
    }

    private function buildLoginCaptchaPayload(string $code): array
    {
        $noise = '';
        for ($i = 0; $i < 6; $i++) {
            $cx = 30 + ($i * 48);
            $cy = random_int(22, 58);
            $rx = random_int(28, 46);
            $ry = random_int(14, 24);
            $fill = ['#ffb3b3', '#c7d2fe', '#bbf7d0', '#fde68a', '#f9a8d4', '#bfdbfe'][$i % 6];
            $noise .= "<ellipse cx='{$cx}' cy='{$cy}' rx='{$rx}' ry='{$ry}' fill='{$fill}' fill-opacity='0.8' />";
        }

        $lines = '';
        for ($i = 0; $i < 5; $i++) {
            $x1 = random_int(0, 280);
            $y1 = random_int(0, 80);
            $x2 = random_int(0, 280);
            $y2 = random_int(0, 80);
            $color = ['#16a34a', '#2563eb', '#dc2626', '#7c3aed', '#ea580c'][$i % 5];
            $lines .= "<line x1='{$x1}' y1='{$y1}' x2='{$x2}' y2='{$y2}' stroke='{$color}' stroke-width='2' stroke-opacity='0.35' />";
        }

        $chars = '';
        $letters = str_split($code);
        foreach ($letters as $index => $char) {
            $x = 32 + ($index * 38);
            $y = random_int(48, 58);
            $rotate = random_int(-12, 12);
            $size = random_int(28, 34);
            $color = ['#111827', '#1d4ed8', '#7c2d12', '#14532d', '#581c87', '#0f172a'][$index % 6];
            $chars .= "<text x='{$x}' y='{$y}' fill='{$color}' font-size='{$size}' font-family='Verdana, Arial, sans-serif' font-weight='700' transform='rotate({$rotate} {$x} {$y})'>{$char}</text>";
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="280" height="80" viewBox="0 0 280 80">
  <rect width="280" height="80" rx="8" fill="#f8fafc"/>
  {$noise}
  {$lines}
  {$chars}
</svg>
SVG;

        return [
            'image' => 'data:image/svg+xml;base64,' . base64_encode($svg),
        ];
    }

    private function safeLoginRedirect(string $redirect): string
    {
        if ($redirect === '') {
            return '';
        }

        $urlRoot = rtrim(URLROOT, '/');
        $normalized = $redirect;

        if (str_starts_with($normalized, 'index.php')) {
            $normalized = $urlRoot . '/' . ltrim($normalized, '/');
        } elseif (str_starts_with($normalized, '/')) {
            $normalized = $urlRoot . $normalized;
        } elseif (!str_starts_with($normalized, $urlRoot)) {
            return '';
        }

        $path = parse_url($normalized, PHP_URL_PATH);
        if (!is_string($path)) {
            return '';
        }

        $route = resolve_clean_route($path);
        if ($route !== null) {
            $module = (string) ($route['module'] ?? '');
            $page = (string) ($route['page'] ?? '');
        } else {
            $query = parse_url($normalized, PHP_URL_QUERY);
            if (!is_string($query) || $query === '') {
                return '';
            }

            parse_str($query, $params);
            $module = (string)($params['module'] ?? '');
            $page = (string)($params['page'] ?? '');
        }

        if ($module === 'user') {
            $blocked = ['login', 'logout', 'register', 'forgot-password', 'reset-password'];
            return ($page !== '' && !in_array($page, $blocked, true)) ? $normalized : '';
        }

        if ($module === 'host') {
            $blocked = ['logout'];
            return ($page !== '' && !in_array($page, $blocked, true)) ? $normalized : '';
        }

        return '';
    }

    // CONTACT FORM HANDLER
    
    private function wishlistReturnUrl(string $returnTo): string
    {
        $safeReturn = $this->safeLoginRedirect($returnTo);
        if ($safeReturn !== '') {
            return $safeReturn;
        }

        $referer = (string)($_SERVER['HTTP_REFERER'] ?? '');
        $safeReferer = $this->safeLoginRedirect($referer);
        if ($safeReferer !== '') {
            return $safeReferer;
        }

        return URLROOT . '/index.php?module=user&page=grid-listing';
    }

    public function sendContact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/index.php?module=user&page=contact');
            exit;
        }

        $name    = trim($_POST['contact_name']    ?? '');
        $email   = trim($_POST['contact_email']   ?? '');
        $subject = trim($_POST['contact_subject'] ?? '');
        $message = trim($_POST['contact_message'] ?? '');

        // Basic validation
        if ($name === '' || $email === '' || $subject === '' || $message === '') {
            $_SESSION['flash_toast'] = [
                'type'    => 'danger',
                'message' => 'Please fill in all fields before sending.',
            ];
            header('Location: ' . URLROOT . '/index.php?module=user&page=contact');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_toast'] = [
                'type'    => 'danger',
                'message' => 'Please enter a valid email address.',
            ];
            header('Location: ' . URLROOT . '/index.php?module=user&page=contact');
            exit;
        }

        // ── Send email to admin via HostMailer ──
        require_once __DIR__ . '/../../models/host/HostModel.php';
        require_once __DIR__ . '/../../services/HostMailer.php';

        $hostModel  = new HostModel();
        $adminEmail = $hostModel->getAdminEmail();

        if ($adminEmail !== '') {
            $mailer = new HostMailer();
            $mailer->sendContactFormMail($adminEmail, $name, $email, $subject, $message);
        }

        // Show success toast and redirect back to contact page
        $_SESSION['flash_toast'] = [
            'type'    => 'success',
            'message' => 'Message sent successfully! We\'ll get back to you soon. ✉️',
        ];
        header('Location: ' . URLROOT . '/index.php?module=user&page=contact');
        exit;
    }
}
