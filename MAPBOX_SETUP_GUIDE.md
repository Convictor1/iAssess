# 🗺️ Mapbox Integration Setup Guide

## Overview

The iAssess system has been migrated from Google Maps to Mapbox for the Lot Plotter functionality. This guide explains how to set up your Mapbox API keys.

## 🔑 Required API Keys

### 1. Mapbox Access Token

- **Purpose**: Main authentication token for Mapbox services
- **Get it from**: [Mapbox Account Access Tokens](https://account.mapbox.com/access-tokens/)
- **Cost**: Free tier available with generous limits

### 2. Mapbox Style URL (Optional)

- **Purpose**: Custom map styling
- **Default**: `mapbox://styles/mapbox/streets-v11`
- **Alternatives**:
  - `mapbox://styles/mapbox/outdoors-v11` (for satellite view)
  - `mapbox://styles/mapbox/light-v11` (for light theme)
  - `mapbox://styles/mapbox/dark-v11` (for dark theme)

## 🚀 Setup Instructions

### Option 1: Environment Variables (Recommended)

1. **Create a `.env` file** in your project root directory:

```bash
# .env file
MAPBOX_ACCESS_TOKEN=pk.your_actual_mapbox_token_here
MAPBOX_STYLE_URL=mapbox://styles/mapbox/streets-v11
CI_ENVIRONMENT=development
```

2. **Restart your web server** after creating the .env file

### Option 2: Server Environment Variables

Set these environment variables in your web server configuration:

**Apache (.htaccess):**

```apache
SetEnv MAPBOX_ACCESS_TOKEN "pk.your_actual_mapbox_token_here"
SetEnv MAPBOX_STYLE_URL "mapbox://styles/mapbox/streets-v11"
```

**Nginx:**

```nginx
fastcgi_param MAPBOX_ACCESS_TOKEN "pk.your_actual_mapbox_token_here";
fastcgi_param MAPBOX_STYLE_URL "mapbox://styles/mapbox/streets-v11";
```

### Option 3: PHP Configuration

Add to your `php.ini` or set via PHP:

```php
putenv('MAPBOX_ACCESS_TOKEN=pk.your_actual_mapbox_token_here');
putenv('MAPBOX_STYLE_URL=mapbox://styles/mapbox/streets-v11');
```

## 🔧 Verification

After setting up your API keys:

1. **Open the Lot Plotter** in your iAssess system
2. **Check the browser console** for any authentication errors
3. **Verify the map loads** with your Mapbox style

## 📊 Mapbox Free Tier Limits

- **50,000 map loads per month**
- **100,000 geocoding requests per month**
- **5,000 directions requests per month**
- **Sufficient for most small to medium organizations**

## 🚨 Troubleshooting

### Common Issues:

1. **"Invalid access token" error**

   - Verify your token is correct
   - Check if token has expired
   - Ensure token has proper permissions

2. **Map not loading**

   - Check browser console for errors
   - Verify internet connection
   - Check if Mapbox services are accessible

3. **Geocoding not working**
   - Verify geocoding permissions on your token
   - Check request limits
   - Ensure proper country restrictions

### Debug Mode:

Enable debug mode by checking the browser console for detailed error messages.

## 🔒 Security Notes

- **Never commit your .env file** to version control
- **Use environment variables** instead of hardcoded keys
- **Rotate tokens regularly** for production environments
- **Monitor usage** through your Mapbox account

## 📞 Support

- **Mapbox Documentation**: [https://docs.mapbox.com/](https://docs.mapbox.com/)
- **Mapbox Support**: [https://support.mapbox.com/](https://support.mapbox.com/)
- **iAssess Issues**: Check your project's issue tracker

---

**Note**: This migration replaces the previous Google Maps integration. All existing functionality has been preserved and enhanced with Mapbox features.
