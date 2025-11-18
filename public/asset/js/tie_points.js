/**
 * Tie Points Data - Loaded from tiepoints 2025.json
 * Supports all provinces and municipalities in the Philippines
 * PRS92 Coordinate System (Northing/Easting) and WGS84 (Lat/Lon)
 */

// Initialize empty tie points object - will be populated from JSON
window.IrigaTiePoints = {};
window.AllTiePoints = []; // Array of all tie points for filtering/searching

// Load tie points from JSON file
(function() {
    // Ensure BASE_URL ends with a slash
    const baseUrl = (window.BASE_URL || '').replace(/\/$/, '') + '/';
    // Encode the filename to handle spaces properly
    const tiePointsUrl = baseUrl + 'public/asset/' + encodeURIComponent('tiepoints 2025.json');
    
    fetch(tiePointsUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to load tiepoints: ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            // Validate data structure
            if (!Array.isArray(data)) {
                throw new Error('Tiepoints data is not an array');
            }
            
            // Store all tie points in array
            window.AllTiePoints = data;
            
            // Transform to the expected format for backward compatibility
            // Create an indexed object where key is the index
            const transformed = {};
            data.forEach((point, index) => {
                const key = index.toString();
                transformed[key] = {
                    northing: point.Y || 0,
                    easting: point.X || 0,
                    lat: point.Lat || 0,
                    lon: point.Lon || 0,
                    description: point['Tie Point'] || '',
                    province: point.Province || '',
                    municipality: point.Municipality || '',
                    zone: point.Zone || 0
                };
            });
            
            window.IrigaTiePoints = transformed;
            
            // Log sample data for debugging
            if (data.length > 0) {
                console.log('Sample tie point:', data[0]);
                console.log('Sample provinces:', [...new Set(data.slice(0, 100).map(p => p.Province))].slice(0, 10));
            }
            
            // Trigger custom event when tie points are loaded
            window.dispatchEvent(new CustomEvent('tiepointsLoaded', { 
                detail: { count: data.length } 
            }));
            
            console.log(`✓ Loaded ${data.length} tie points from tiepoints 2025.json`);
        })
        .catch(error => {
            console.error('Error loading tie points:', error);
            // Fallback: dispatch event even on error so UI can handle it
            window.dispatchEvent(new CustomEvent('tiepointsLoaded', { 
                detail: { count: 0, error: error.message } 
            }));
        });
})();

