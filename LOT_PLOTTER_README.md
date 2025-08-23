# 🗺️ Lot Plotter Tool - Property Mapping System

## 📋 Overview

The **Lot Plotter** is a comprehensive property mapping tool integrated into the iAssess system that allows assessors to:

- **Visualize properties** on Google Maps with interactive markers and polygons
- **Plot new lots** with drawing tools and coordinate input
- **Search properties** by title number, lot number, address, or owner name
- **View property details** including boundaries, land area, and ownership information
- **Export mapping data** for reporting and analysis

## 🚀 Features

### 🗺️ **Interactive Google Maps**

- **Property Markers**: Color-coded by property type (residential, commercial, agricultural, etc.)
- **Boundary Polygons**: Visual representation of lot boundaries when coordinates are available
- **Info Windows**: Click on markers/polygons to view detailed property information
- **Drawing Tools**: Built-in tools for creating new lot boundaries

### 📊 **Property Management**

- **Property List View**: Tabular display of all properties with search and filter capabilities
- **Property Details**: Comprehensive information including title numbers, lot/block numbers, addresses
- **Status Tracking**: Visual indicators for property status (active, inactive, disputed, under review)
- **Owner Information**: Property owner details and contact information

### 🎨 **Lot Plotting Tools**

- **Manual Input**: Enter lot details including title number, lot number, block number
- **Coordinate Input**: Support for manual coordinate entry or drawing on map
- **Property Type Selection**: Choose from residential, commercial, industrial, agricultural, institutional
- **Validation**: Built-in validation for required fields and data integrity

### 🔍 **Search & Filter**

- **Real-time Search**: Search across title numbers, lot numbers, addresses, and owner names
- **Advanced Filtering**: Filter by property type, status, and location
- **Quick Navigation**: Switch between map view and list view seamlessly

## 🛠️ Setup Instructions

### 1. **Google Maps API Key**

```html
<!-- Replace YOUR_API_KEY with your actual Google Maps API key -->
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=drawing,geometry,places"></script>
```

**Required Google Maps APIs:**

- Maps JavaScript API
- Drawing Library
- Geometry Library
- Places API
- Geocoding API

### 2. **Database Requirements**

The tool requires the following database tables and fields:

#### **Properties Table**

```sql
CREATE TABLE `properties` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `title_number` varchar(100) DEFAULT NULL,
  `lot_no` varchar(50) DEFAULT NULL,
  `block_no` varchar(50) DEFAULT NULL,
  `property_type` enum('residential','commercial','industrial','agricultural','institutional','other') NOT NULL,
  `full_address` text DEFAULT NULL,
  `land_area` decimal(15,2) DEFAULT NULL,
  `status` enum('active','inactive','disputed','under_review') DEFAULT 'active',
  `boundaries_north` varchar(255) DEFAULT NULL,
  `boundaries_south` varchar(255) DEFAULT NULL,
  `boundaries_east` varchar(255) DEFAULT NULL,
  `boundaries_west` varchar(255) DEFAULT NULL,
  `coordinates` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
);
```

#### **Users Table** (for owner information)

```sql
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  -- other fields...
  PRIMARY KEY (`id`)
);
```

### 3. **API Endpoints**

The following API endpoints are automatically created:

- `GET /assessor/properties-for-mapping` - Fetch all properties for mapping
- `GET /assessor/search-properties?q={search_term}` - Search properties
- `POST /assessor/save-lot-plotting` - Save new lot plotting data

## 📱 Usage Guide

### **Opening the Lot Plotter**

1. Navigate to the **Assessor Dashboard**
2. Click on the **"Assessor Tools"** section
3. Click the **"Open Plotter"** button on the **Lot Plotter** card

### **Using the Map View**

1. **Navigate**: Use mouse to pan and zoom the map
2. **View Properties**: Click on markers or polygons to see property details
3. **Search**: Use the search bar to find specific properties
4. **Legend**: Reference the color-coded legend for property types

### **Adding New Lots**

1. Switch to the **"Lot Plotting"** tab
2. Fill in the required information:
   - **Title Number**: Unique property identifier
   - **Lot Number**: Lot identifier within the block
   - **Block Number**: Block identifier
   - **Property Type**: Select from dropdown
   - **Coordinates**: Enter manually or draw on map
3. Click **"Save Lot"** to create the new property

### **Property List View**

1. Switch to the **"Property List"** tab
2. View all properties in a table format
3. Use search to filter properties
4. Click action buttons to:
   - **View on Map**: Center map on selected property
   - **Edit Details**: Modify property information

## 🎨 Customization

### **Property Type Colors**

```css
.legend-marker.residential {
  background-color: #3b82f6;
}
.legend-marker.commercial {
  background-color: #10b981;
}
.legend-marker.agricultural {
  background-color: #06b6d4;
}
.legend-marker.industrial {
  background-color: #f59e0b;
}
.legend-marker.institutional {
  background-color: #6b7280;
}
```

### **Map Styles**

```javascript
function getMapStyles() {
  return [
    {
      featureType: "poi",
      elementType: "labels",
      stylers: [{ visibility: "off" }],
    },
    // Add more custom styles as needed
  ];
}
```

### **Info Window Content**

```javascript
function createLotInfoWindow(property) {
  return `
        <div class="lot-info-window">
            <h6><strong>${property.title_number || "N/A"}</strong></h6>
            <p><strong>Lot:</strong> ${property.lot_no || "N/A"}</p>
            <p><strong>Block:</strong> ${property.block_no || "N/A"}</p>
            <p><strong>Type:</strong> ${property.property_type}</p>
            <p><strong>Address:</strong> ${property.full_address || "N/A"}</p>
            <p><strong>Land Area:</strong> ${
              property.land_area ? property.land_area + " sqm" : "N/A"
            }</p>
            <p><strong>Status:</strong> ${property.status}</p>
        </div>
    `;
}
```

## 🔧 Technical Implementation

### **Frontend Components**

- **Modal Structure**: Bootstrap modal with tabbed interface
- **Google Maps Integration**: Full-featured map with drawing tools
- **Responsive Design**: Mobile-friendly interface
- **Real-time Updates**: Dynamic property loading and display

### **Backend Services**

- **Property Management**: CRUD operations for properties
- **Search & Filter**: Advanced property search capabilities
- **Data Validation**: Input validation and sanitization
- **Error Handling**: Comprehensive error handling and logging

### **JavaScript Functions**

```javascript
// Core functions
initializeLotPlotter(); // Initialize the tool
initGoogleMap(); // Set up Google Maps
loadLotProperties(); // Load property data
plotExistingLots(); // Display properties on map
searchLots(); // Search functionality
createLotPolygon(); // Create boundary polygons
createLotMarker(); // Create property markers
```

## 🚨 Troubleshooting

### **Common Issues**

#### **1. Google Maps Not Loading**

- **Check API Key**: Ensure your Google Maps API key is valid
- **Enable APIs**: Verify all required Google Maps APIs are enabled
- **Billing**: Ensure Google Cloud billing is set up

#### **2. Properties Not Displaying**

- **Database Connection**: Check database connectivity
- **Data Format**: Verify property data format matches expected structure
- **API Endpoints**: Ensure routes are properly configured

#### **3. Drawing Tools Not Working**

- **Libraries**: Verify drawing library is included in API call
- **Permissions**: Check if user has drawing permissions
- **Browser Support**: Ensure modern browser compatibility

### **Debug Information**

```javascript
// Enable console logging for debugging
console.log("Properties loaded:", properties);
console.log("Map initialized:", lotMap);
console.log("Markers created:", lotMarkers);
```

## 📈 Future Enhancements

### **Planned Features**

- **Batch Import**: Import multiple properties from CSV/Excel
- **Advanced Drawing**: More sophisticated boundary drawing tools
- **Property Photos**: Integration with property image system
- **Export Options**: Multiple export formats (PDF, KML, Shapefile)
- **Mobile App**: Native mobile application for field work

### **Integration Possibilities**

- **GIS Systems**: Integration with external GIS platforms
- **Satellite Imagery**: High-resolution satellite image overlays
- **3D Visualization**: Three-dimensional property visualization
- **Real-time Updates**: Live property data synchronization

## 📞 Support

For technical support or feature requests:

1. **Check Documentation**: Review this README and code comments
2. **Review Logs**: Check application and error logs
3. **Test API Endpoints**: Verify API functionality
4. **Contact Development Team**: Submit issues through proper channels

## 📄 License

This tool is part of the iAssess system and follows the same licensing terms.

---

**🎯 The Lot Plotter tool provides assessors with powerful property mapping capabilities, making it easier to visualize, manage, and analyze property data within the iAssess system.**
