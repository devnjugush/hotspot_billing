async function getClientMacAddress() {
    try {
        // Try to get MAC address from URL parameters (if provided by hotspot system)
        const urlParams = new URLSearchParams(window.location.search);
        const macFromUrl = urlParams.get('client_mac') || urlParams.get('mac');
        
        if (macFromUrl) {
            return macFromUrl;
        }

        // Try to get network interfaces if available
        if (navigator.networkInformation) {
            const connection = navigator.networkInformation;
            if (connection.type === 'wifi' || connection.type === 'ethernet') {
                // This is a rough approximation - real MAC would come from the hotspot system
                return 'SIMULATED' + Math.random().toString(16).substr(2, 10);
            }
        }

        // Fallback for testing - in production, this should come from the hotspot system
        return 'SIMULATED' + Math.random().toString(16).substr(2, 10);
    } catch (error) {
        console.error('Error getting MAC address:', error);
        return null;
    }
}
