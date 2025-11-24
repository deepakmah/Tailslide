# Exinent YouTube Shorts Extension for Magento 2

This extension enables support for YouTube Shorts URLs in Magento 2 product video functionality.

## Features

- **YouTube Shorts URL Support**: Accept YouTube Shorts URLs in product video fields
- **Automatic URL Conversion**: Converts Shorts URLs to regular YouTube URLs for compatibility
- **Enhanced Validation**: Extends Magento's video URL validation to support Shorts
- **Admin UI Enhancements**: Provides helpful hints and validation messages
- **Seamless Integration**: Works with existing Magento video functionality

## Supported URL Formats

- `https://www.youtube.com/shorts/VIDEO_ID`
- `https://youtu.be/shorts/VIDEO_ID`
- Regular YouTube URLs (existing support maintained)

## Installation

1. **Copy Extension Files**:
   ```bash
   # Copy the extension to your Magento installation
   cp -r app/code/Exinent/YoutubeShorts /path/to/your/magento/app/code/Exinent/YoutubeShorts
   ```

2. **Enable the Module**:
   ```bash
   php bin/magento module:enable Exinent_YoutubeShorts
   ```

3. **Run Setup**:
   ```bash
   php bin/magento setup:upgrade
   php bin/magento setup:di:compile
   php bin/magento setup:static-content:deploy
   ```

4. **Clear Cache**:
   ```bash
   php bin/magento cache:flush
   ```

## Usage

1. Go to **Catalog > Products** in Magento Admin
2. Edit or create a product
3. Navigate to the **Images and Videos** tab
4. Click **Add Video**
5. Enter a YouTube Shorts URL in the **Video URL** field
6. The extension will automatically validate and convert the URL

## How It Works

- **URL Detection**: Detects YouTube Shorts URLs using pattern matching
- **URL Conversion**: Converts Shorts URLs to regular YouTube URLs (`watch?v=VIDEO_ID`)
- **Validation Override**: Extends Magento's validation to accept Shorts URLs
- **Metadata Storage**: Preserves information about the original URL type

## Technical Details

### Key Components

- **Helper/Data.php**: Core URL processing and validation logic
- **Plugin/MediaHelper.php**: Overrides video URL validation
- **Plugin/ExternalVideoEntryConverter.php**: Handles video entry conversion
- **Observer/MediaSaveBefore.php**: Processes URLs before saving
- **JavaScript Validator**: Client-side validation and UI enhancements

### Compatibility

- Magento 2.3.x and 2.4.x
- PHP 7.3+
- Requires Magento_ProductVideo module

## Support

For issues or questions, please contact Exinent LLC.

## License

Copyright (c) 2024 Exinent LLC. All rights reserved.
