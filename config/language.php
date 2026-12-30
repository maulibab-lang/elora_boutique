
<?php

// Start Session Safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Available Languages
$languages = [
    "en" => "English",
    "gu" => "Gujarati",
    "hi" => "Hindi"
];

// Change Language
if (isset($_POST['change_language'])) {

    $selected = $_POST['language'] ?? 'en';

    if (array_key_exists($selected, $languages)) {
        $_SESSION['language'] = $selected;
    }
}

// Current Language
$current_language = $_SESSION['language'] ?? 'en';

// Website Translations
$translations = [

    // ENGLISH
    "en" => [

        "welcome" => "Welcome to ELORA",
        "tagline" => "Elegance in Every Thread",
        "home" => "Home",
        "collections" => "Collections",
        "about" => "About Us",
        "contact" => "Contact Us",
        "login" => "Login",
        "register" => "Register",
        "cart" => "Shopping Cart",
        "search" => "Search Products",
        "language" => "Choose Your Language",
        "shop" => "Shop Now",
        "wishlist" => "Wishlist",
        "compare" => "Compare Products",
        "orders" => "My Orders",
        "profile" => "My Profile",
        "settings" => "Settings",
        "logout" => "Logout",
        "tracking" => "Track Order",
        "offers" => "Special Offers",
        "assistant" => "ELORA Fashion Assistant",
        "custom" => "Custom Designer",
        "tryon" => "Virtual Try-On",
        "recommended" => "Recommended For You",
        "recent" => "Recently Viewed",
        "gift" => "Gift Cards",
        "loyalty" => "Loyalty Points",
        "stock" => "Stock Availability",
        "invoice" => "My Invoice",
        "flash" => "Flash Sale"

    ],

    // GUJARATI
    "gu" => [

        "welcome" => "ELORA માં આપનું સ્વાગત છે",
        "tagline" => "દરેક વસ્ત્રમાં સુંદરતા",
        "home" => "હોમ",
        "collections" => "કલેક્શન",
        "about" => "અમારા વિશે",
        "contact" => "સંપર્ક કરો",
        "login" => "લોગિન",
        "register" => "રજીસ્ટર",
        "cart" => "શોપિંગ કાર્ટ",
        "search" => "પ્રોડક્ટ શોધો",
        "language" => "તમારી ભાષા પસંદ કરો",
        "shop" => "હમણાં ખરીદો",
        "wishlist" => "મનપસંદ",
        "compare" => "પ્રોડક્ટ સરખાવો",
        "orders" => "મારા ઓર્ડર",
        "profile" => "મારી પ્રોફાઇલ",
        "settings" => "સેટિંગ્સ",
        "logout" => "લોગઆઉટ",
        "tracking" => "ઓર્ડર ટ્રેક કરો",
        "offers" => "ખાસ ઓફર્સ",
        "assistant" => "ELORA ફેશન આસિસ્ટન્ટ",
        "custom" => "કસ્ટમ ડિઝાઇનર",
        "tryon" => "વર્ચ્યુઅલ ટ્રાય-ઓન",
        "recommended" => "તમારા માટે ખાસ",
        "recent" => "તાજેતરમાં જોયેલા",
        "gift" => "ગિફ્ટ કાર્ડ",
        "loyalty" => "લોયલ્ટી પોઇન્ટ્સ",
        "stock" => "સ્ટોક ઉપલબ્ધતા",
        "invoice" => "મારું ઇન્વોઇસ",
        "flash" => "ફ્લેશ સેલ"

    ],

    // HINDI
    "hi" => [

        "welcome" => "ELORA में आपका स्वागत है",
        "tagline" => "हर परिधान में खूबसूरती",
        "home" => "होम",
        "collections" => "कलेक्शन",
        "about" => "हमारे बारे में",
        "contact" => "संपर्क करें",
        "login" => "लॉगिन",
        "register" => "रजिस्टर",
        "cart" => "शॉपिंग कार्ट",
        "search" => "प्रोडक्ट खोजें",
        "language" => "अपनी भाषा चुनें",
        "shop" => "अभी खरीदें",
        "wishlist" => "पसंदीदा",
        "compare" => "प्रोडक्ट की तुलना",
        "orders" => "मेरे ऑर्डर",
        "profile" => "मेरी प्रोफाइल",
        "settings" => "सेटिंग्स",
        "logout" => "लॉगआउट",
        "tracking" => "ऑर्डर ट्रैक करें",
        "offers" => "खास ऑफर्स",
        "assistant" => "ELORA फैशन असिस्टेंट",
        "custom" => "कस्टम डिजाइनर",
        "tryon" => "वर्चुअल ट्राय-ऑन",
        "recommended" => "आपके लिए खास",
        "recent" => "हाल ही में देखे गए",
        "gift" => "गिफ्ट कार्ड",
        "loyalty" => "लॉयल्टी पॉइंट्स",
        "stock" => "स्टॉक उपलब्धता",
        "invoice" => "मेरा इनवॉइस",
        "flash" => "फ्लैश सेल"

    ]

];

// Translation Function (ONLY ONE)
function t($key) {

    global $translations, $current_language;

    return $translations[$current_language][$key]
        ?? $translations['en'][$key]
        ?? $key;

}

?>
