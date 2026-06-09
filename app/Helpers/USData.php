<?php

namespace App\Helpers;

class USData
{
    public static function states(): array
    {
        return [
            'AL'=>'Alabama','AK'=>'Alaska','AZ'=>'Arizona','AR'=>'Arkansas',
            'CA'=>'California','CO'=>'Colorado','CT'=>'Connecticut','DE'=>'Delaware',
            'FL'=>'Florida','GA'=>'Georgia','HI'=>'Hawaii','ID'=>'Idaho',
            'IL'=>'Illinois','IN'=>'Indiana','IA'=>'Iowa','KS'=>'Kansas',
            'KY'=>'Kentucky','LA'=>'Louisiana','ME'=>'Maine','MD'=>'Maryland',
            'MA'=>'Massachusetts','MI'=>'Michigan','MN'=>'Minnesota','MS'=>'Mississippi',
            'MO'=>'Missouri','MT'=>'Montana','NE'=>'Nebraska','NV'=>'Nevada',
            'NH'=>'New Hampshire','NJ'=>'New Jersey','NM'=>'New Mexico','NY'=>'New York',
            'NC'=>'North Carolina','ND'=>'North Dakota','OH'=>'Ohio','OK'=>'Oklahoma',
            'OR'=>'Oregon','PA'=>'Pennsylvania','RI'=>'Rhode Island','SC'=>'South Carolina',
            'SD'=>'South Dakota','TN'=>'Tennessee','TX'=>'Texas','UT'=>'Utah',
            'VT'=>'Vermont','VA'=>'Virginia','WA'=>'Washington','WV'=>'West Virginia',
            'WI'=>'Wisconsin','WY'=>'Wyoming','DC'=>'District of Columbia',
        ];
    }

    public static function ports(): array
    {
        return [
            'Los Angeles, CA (POLA)',
            'Long Beach, CA (POLB)',
            'New York / New Jersey (Port Newark)',
            'Houston, TX (Barbours Cut)',
            'Houston, TX (Bayport)',
            'Savannah, GA (GPA)',
            'Seattle, WA',
            'Tacoma, WA',
            'Oakland, CA',
            'Miami, FL (PortMiami)',
            'Charleston, SC',
            'Baltimore, MD (Seagirt)',
            'Norfolk, VA (Virginia International)',
            'Boston, MA (Conley)',
            'New Orleans, LA',
            'Jacksonville, FL (JAXPORT)',
        ];
    }

    public static function steamshipLines(): array
    {
        return [
            'Maersk','MSC','CMA CGM','COSCO','Evergreen','Hapag-Lloyd',
            'ONE (Ocean Network Express)','Yang Ming','HMM','ZIM','PIL',
            'OOCL','APL','Hamburg Sud','Matson','SEALAND',
        ];
    }

    public static function hazmatClasses(): array
    {
        return [
            '1.1'=>'Class 1.1 – Mass Explosive','1.2'=>'Class 1.2 – Projection Hazard',
            '1.3'=>'Class 1.3 – Fire Hazard','2.1'=>'Class 2.1 – Flammable Gas',
            '2.2'=>'Class 2.2 – Non-Flammable Gas','2.3'=>'Class 2.3 – Toxic Gas',
            '3'=>'Class 3 – Flammable Liquid','4.1'=>'Class 4.1 – Flammable Solid',
            '4.2'=>'Class 4.2 – Spontaneous Combustion','4.3'=>'Class 4.3 – Water Reactive',
            '5.1'=>'Class 5.1 – Oxidizer','5.2'=>'Class 5.2 – Organic Peroxide',
            '6.1'=>'Class 6.1 – Toxic','6.2'=>'Class 6.2 – Infectious',
            '7'=>'Class 7 – Radioactive','8'=>'Class 8 – Corrosive','9'=>'Class 9 – Misc',
        ];
    }

    public static function vehicleTypes(): array
    {
        return [
            'Semi Truck / 18-Wheeler','Box Truck','Flatbed Truck',
            'Tow Truck – Wheel Lift','Tow Truck – Flatbed/Rollback',
            'Heavy Wrecker','Medium Duty Wrecker','Cargo Van',
            'Pickup Truck','Tanker','Refrigerated Trailer','Container Chassis',
        ];
    }
}
