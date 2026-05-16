<svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <!-- Background Circle -->
    <circle cx="100" cy="100" r="95" fill="#1F2937" stroke="#3B82F6" stroke-width="2"/>
    
    <!-- Calendar Icon -->
    <g transform="translate(50, 60)">
        <!-- Calendar Border -->
        <rect x="0" y="15" width="100" height="70" fill="none" stroke="#3B82F6" stroke-width="2" rx="4"/>
        
        <!-- Calendar Header -->
        <rect x="0" y="15" width="100" height="15" fill="#3B82F6" rx="4"/>
        
        <!-- Calendar Days -->
        <text x="50" y="28" font-size="10" font-weight="bold" text-anchor="middle" fill="white">Mo Tu We</text>
        
        <!-- Day Circles -->
        <circle cx="15" cy="50" r="4" fill="#10B981"/>
        <circle cx="35" cy="50" r="4" fill="#10B981"/>
        <circle cx="55" cy="50" r="4" fill="#10B981"/>
        <circle cx="75" cy="50" r="4" fill="#F59E0B"/>
        
        <circle cx="15" cy="65" r="4" fill="#EF4444"/>
        <circle cx="35" cy="65" r="4" fill="#3B82F6"/>
        <circle cx="55" cy="65" r="4" fill="#3B82F6"/>
        <circle cx="75" cy="65" r="4" fill="#8B5CF6"/>
    </g>
    
    <!-- Event Indicator (star/sparkle) -->
    <g transform="translate(130, 65)">
        <path d="M 0 -12 L 3 -3 L 12 -1 L 6 5 L 8 14 L 0 10 L -8 14 L -6 5 L -12 -1 L -3 -3 Z" fill="#F59E0B" stroke="#FCD34D" stroke-width="1"/>
    </g>
    
    <!-- Text underneath -->
    <text x="100" y="180" font-size="16" font-weight="bold" text-anchor="middle" fill="#3B82F6">EVENTS</text>
</svg>
