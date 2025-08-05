<?php
require_once 'config.php';

// Function to create banner image from source image
function createBannerImage($sourceImage, $destinationName) {
    // Load the source image
    $source = imagecreatefromjpeg($sourceImage);
    if (!$source) {
        echo "Error: Could not load source image for $destinationName\n";
        return false;
    }

    // Get source image dimensions
    $sourceWidth = imagesx($source);
    $sourceHeight = imagesy($source);

    // Banner dimensions (16:9 aspect ratio)
    $bannerWidth = 1920;
    $bannerHeight = 1080;

    // Create new banner image
    $banner = imagecreatetruecolor($bannerWidth, $bannerHeight);

    // Calculate dimensions to maintain aspect ratio while filling the banner
    $ratio = max($bannerWidth / $sourceWidth, $bannerHeight / $sourceHeight);
    $newWidth = $sourceWidth * $ratio;
    $newHeight = $sourceHeight * $ratio;

    // Calculate position to center the image
    $x = ($bannerWidth - $newWidth) / 2;
    $y = ($bannerHeight - $newHeight) / 2;

    // Resize and copy the source image to the banner
    imagecopyresampled($banner, $source, $x, $y, 0, 0, $newWidth, $newHeight, $sourceWidth, $sourceHeight);

    // Add a dark overlay for better text visibility
    $overlay = imagecreatetruecolor($bannerWidth, $bannerHeight);
    $black = imagecolorallocate($overlay, 0, 0, 0);
    imagefill($overlay, 0, 0, $black);
    imagecopymerge($banner, $overlay, 0, 0, 0, 0, $bannerWidth, $bannerHeight, 50); // 50% opacity

    // Save the banner image
    $bannerFileName = 'Images/' . strtolower($destinationName) . '-banner.jpg';
    imagejpeg($banner, $bannerFileName, 90); // 90% quality

    // Free up memory
    imagedestroy($source);
    imagedestroy($banner);
    imagedestroy($overlay);

    return $bannerFileName;
}

// Get all active destinations from database
$sql = "SELECT name, image FROM destinations WHERE status = 'active'";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $sourceImage = 'Images/' . $row['image'];
        $destinationName = $row['name'];
        
        // Check if source image exists
        if (file_exists($sourceImage)) {
            // Generate banner image
            $bannerFileName = createBannerImage($sourceImage, $destinationName);
            
            if ($bannerFileName) {
                // Update database with banner image filename
                $bannerImageName = basename($bannerFileName);
                $updateSql = "UPDATE destinations SET banner_image = ? WHERE name = ?";
                $stmt = mysqli_prepare($conn, $updateSql);
                mysqli_stmt_bind_param($stmt, "ss", $bannerImageName, $destinationName);
                mysqli_stmt_execute($stmt);
                
                echo "Generated banner image for $destinationName: $bannerImageName\n";
            }
        } else {
            echo "Error: Source image not found for $destinationName: $sourceImage\n";
        }
    }
} else {
    echo "Error fetching destinations from database: " . mysqli_error($conn) . "\n";
}

echo "\nBanner image generation completed!\n";
?> 