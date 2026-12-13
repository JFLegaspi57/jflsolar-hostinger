<?php

namespace App\Support;

/**
 * The DIY solar PV installation tutorial (members only, /account/diy-tutorial):
 * the videos (unlisted YouTube links set in Admin → Page text → DIY Tutorial)
 * and the step-by-step narration of each part.
 */
final class DiyTutorial
{
    public const PATH = '/account/diy-tutorial';

    /** @return list<array{key: string, eyebrow: string, title: string, length: string, intro: string, steps: list<string>}> */
    public static function videos(): array
    {
        return [
            ['key' => 'intro', 'eyebrow' => 'Introduction', 'title' => 'The complete 6kW hybrid solar PV package', 'length' => '1:00',
                'intro' => 'What is in the package, the ratings already calculated for you, and an overview of the four parts.',
                'steps' => [
                    'Install your own solar PV system with the JFL Solar DIY tutorial series: a 6kW GoodWe hybrid, 9.10 kWp of solar panels, and a 16.1 kWh battery, in a four-part video series.',
                    'One-stop shop. The package is complete: everything for a 6kW hybrid solar PV system, from one supplier. Matched and tested equipment, so there is no guessing and there are no missing parts. Free technical support is included for our clients: commissioning, settings and troubleshooting.',
                    'What is in the package. 14 Jinko 650W solar panels, 9.10 kWp in total. The GoodWe GW6000-ES-C10 6kW hybrid inverter. The GoodWe Lynx A G4 16.1 kWh battery. The Jinlai mounting system, the Projoy RSD and the E-stop. The DC and AC enclosure with all safety devices and the ATS. Cables, 32mm HDPE conduit, the hinged cable tray and the grounding.',
                    'Already calculated. Every breaker, surge protector and cable is already sized and matched to this system, according to the GoodWe manual and our layout drawing. DC MCB 20A 2P 600V with a 600V DC SPD on each string. A 160A 2P DC MCCB for the battery. Two 50A 2P AC MCBs, one for back-up and one for the grid, with a 275V AC SPD. A 63A 2P ATS. Cables: 6mm² for PV, 50mm² for the battery, 10mm² for AC. No calculations needed: just install it, step by step.',
                    'The series. Part 1: mounting the solar panels and wiring the strings. Part 2: DC connections, the MPPT inputs and the battery. Part 3: AC connections, the back-up output, the grid input and the ATS. Part 4: commissioning, power-up, settings, and the SEMS+ app.',
                    'Professional advice. Hire a licensed electrician to do the installation. Have it checked by an electrical engineer before power-up. DC and AC voltages here can kill, so safety first, always.',
                    'Start with Part 1. If you need help with commissioning, call us at 0969 471 2098, and our engineers will assist you, for example through a Viber group chat.',
                ]],
            ['key' => 'p1s', 'eyebrow' => 'Part 1 · South-facing roof', 'title' => 'Mounting the solar panels', 'length' => '1:32',
                'intro' => 'L-feet, railings, the two strings of 7 panels, grounding, and the PV cables down to the RSD.',
                'steps' => self::part1(false)],
            ['key' => 'p1ew', 'eyebrow' => 'Part 1 · East-west roof', 'title' => 'Mounting the solar panels', 'length' => '1:32',
                'intro' => 'The same installation on an east-west roof (15° tilt): String 1 faces east, String 2 faces west.',
                'steps' => self::part1(true)],
            ['key' => 'p2', 'eyebrow' => 'Part 2', 'title' => 'DC connections: MPPT inputs & battery', 'length' => '2:11',
                'intro' => 'From the RSD near the PV array to the DC MCBs, DC SPDs and MPPT inputs; the battery through the 160A DC MCCB; the RSD supply and grounding.',
                'steps' => [
                    'Part 2: DC connections, the MPPT inputs and the battery. Equipment: GoodWe GW6000-ES-C10 with 2 MPPTs, GoodWe Lynx A G4 16.1 kWh battery, 160A DC MCCB.',
                    'Step 1: Safety first, everything OFF. The E-stop is pressed, so the RSD is off. The DC MCBs, the DC MCCB, the inverter DC switch and the battery breaker are all off. Use insulated tools and gloves. This is a two-person job. Never work on live DC: it can arc, and it does not switch off by itself.',
                    'Step 2: Start at the RSD, near the PV array. The RSD stays high on the wall nearest the PV array, as in Part 1. Into one 32mm HDPE go the four PV cables from PV OUT, the PV ground wire and the RSD AC supply cable. One pipe only, down the wall and into the building to the enclosure.',
                    'Step 3: Into the enclosure. The 32mm HDPE enters the DC and AC enclosure from the top. The PV ground wire goes to the PE bar. The RSD AC supply cable waits for Step 10. Label every cable and double-check the polarity with a multimeter.',
                    'Step 4: Strings to the DC MCBs. String 1 goes to DC MCB 1, on the top or input side: plus on pole 1, minus on pole 2. String 2 goes to DC MCB 2 the same way. Follow the plus and minus marks on the breaker. Each string has its own DC MCB, 20A, 2-pole, 600V DC. Tighten firmly.',
                    'Step 5: DC SPD in parallel. Jumper the plus and minus of each string to its 600V DC SPD. The SPD ground, the green and yellow wire, goes to the PE bar and then to the main ground. There is one DC MCB and one DC SPD per string.',
                    'Step 6: DC MCB output to the MPPT inputs. Run 6mm² PV cable with MC4 connectors from each DC MCB output, through the cable tray. String 1 goes to PV1 plus and PV1 minus, MPPT 1. String 2 goes to PV2 plus and PV2 minus, MPPT 2. Push each MC4 until it clicks. The string Voc is about 352V, below the 600V maximum.',
                    'Step 7: Battery to the DC MCCB. The battery is the GoodWe Lynx A G4, 16.1 kWh lithium iron phosphate, with its battery breaker off. Use 50mm² battery cable all the way from the battery to the inverter. Connect battery plus, red, and battery minus, black, to the 160A 2-pole DC MCCB, mounted horizontally at the lowest level.',
                    'Step 8: DC MCCB to the inverter battery input. From the other side of the MCCB, run 50mm² cable with OT lugs to the inverter BAT plus and BAT minus. Polarity is critical: red to BAT plus, black to BAT minus. The battery current is 140A maximum. The MCCB is 160A, 2-pole DC, GoodWe\'s minimum.',
                    'Step 9: Battery communication (BMS). Connect the inverter BMS port to the battery COM port. On the RJ45, pin 4 is CAN high and pin 5 is CAN low, on both sides. Use the communication cable supplied with the battery.',
                    'Step 10: RSD supply from the inverter AC output. The RSD needs 230V AC, taken from the AC MCB output of the inverter\'s BACK-UP output. It runs from the AC MCB to the E-stop push button, normally closed, beside the cable tray, then through the tray and the enclosure, and up the same 32mm HDPE to the RSD. Press the E-stop: the RSD switches off and the PV strings shut down.',
                    'Step 11: Grounding, everything to the PE bar. The inverter PE and the battery PE, green and yellow, go to the PE bar, the ground bus bar. The PE bar already has the PV ground and the DC SPD grounds. The main ground cable runs from the PE bar, out of the building, to the ground rod.',
                    'Step 12: Main ground cable to the ground rod. The main ground cable comes out of the wall near the floor. Clamp it to the ground rod outside the house. All grounds meet at one ground rod, so there is no potential difference.',
                    'Step 13: Final check, still all OFF. Check the polarity and tightness of every terminal. Close the cable tray cover and the enclosure door. Everything stays off until commissioning.',
                    'Next, in Part 3: the AC side, the back-up output, the grid input and the ATS.',
                ]],
            ['key' => 'p3', 'eyebrow' => 'Part 3', 'title' => 'AC connections: back-up, grid & ATS', 'length' => '1:46',
                'intro' => 'The inverter back-up output and grid input, the AC MCBs and AC SPD, the ATS, the home loads and the CT sensor.',
                'steps' => [
                    'Part 3: AC connections, the back-up output, the grid and the ATS.',
                    'Step 1: Safety first, everything OFF. Switch off the utility main breaker at the meter or MDP, and lock it out. The inverter DC switch, the battery breaker and all AC MCBs are off. Test with a voltage tester first. Use insulated tools and gloves. This is a two-person job.',
                    'Step 2: Inverter BACK-UP output to the back-up MCB. From the inverter BACK-UP terminal, run L and N with 10mm² THHN wire, through the cable tray and into the enclosure, to the back-up MCB, 50A 2-pole. This is the power that runs your home when the grid is down.',
                    'Step 3: Back-up MCB to ATS input I. Run the back-up MCB output to ATS input I. The inverter is the priority source of the ATS. The RSD supply is already tapped right below the back-up MCB, from Part 2.',
                    'Step 4: Inverter ON-GRID port to the grid MCB. From the inverter ON-GRID terminal, run L and N with 10mm² THHN wire to the grid input MCB, 50A 2-pole. GoodWe requires the ON-GRID and BACK-UP breakers to be at least 50A, with a maximum AC cable size of 10mm².',
                    'Step 5: Utility grid to ATS input II. Bring the utility L and N from the kWh meter, in RSC conduit, to ATS input II. The grid MCB is paralleled on the same ATS II terminal. The grid feeds the inverter and is the backup source of the ATS.',
                    'Step 6: AC SPD in parallel. Jumper L and N from the grid MCB to the 275V AC SPD. The AC SPD ground, green and yellow, goes to the PE bar. It protects the inverter from surges coming from the grid.',
                    'Step 7: ATS output to the home loads (MDP). Run the ATS output to the main distribution panel, the MDP. The feeder is 2 × 8mm² THHN plus a 5.5mm² equipment grounding conductor, in conduit, as in the layout drawing. The home loads run on the inverter, and the grid is the backup.',
                    'Step 8: CT sensor on the grid line. Clamp the CT on the utility live wire only, never on both wires, before any load. The arrow points to the inverter, away from the grid. Run the CT cable to the inverter COM port, CT 1-2: maximum 30 meters, and not a network cable.',
                    'Step 9: AC grounding. Connect the PE of the inverter AC port to the PE bar; the enclosure PE does not replace it. The AC SPD and the MDP grounding conductor are on the same PE bar. One PE bar, one main ground cable, one ground rod, as in Part 2.',
                    'Step 10: Final check, still all OFF. Check every AC terminal: L to L, N to N, all tight. Close the cable tray cover and the enclosure door. Power-up comes in Part 4: commissioning.',
                    'Next, in Part 4: the grounding check, commissioning, the SEMS+ app and the Wi-Fi dongle.',
                ]],
            ['key' => 'p4', 'eyebrow' => 'Part 4', 'title' => 'Commissioning: power-up, settings & SEMS+', 'length' => '1:51',
                'intro' => 'The power-up order, the LCD quick settings, the CT test, the SEMS+ app and getting the Wi-Fi dongle online.',
                'steps' => [
                    'Part 4: commissioning, power-up, settings and the SEMS+ app. GoodWe GW6000-ES-C10 with the Lynx A G4: LCD quick settings, and getting the Wi-Fi dongle online.',
                    'Step 1: Before power-up, final checks. Grounding: the PE bar, the main ground cable and the ground rod are all tight. With a multimeter, check that each PV string reads about 352V Voc with the correct polarity, the battery about 51V, and AC line and neutral are correct. The Wi-Fi dongle is plugged in. This is a two-person job: use insulated tools and gloves.',
                    'Step 2: Power-up, battery first. Switch the battery DC MCCB, 160A, on. Switch the battery breaker on, then press the battery power button. The battery wakes the inverter, a black start. The BMS must talk to the inverter within 15 minutes.',
                    'Step 3: Power-up, PV side. Switch the inverter DC switch on. Switch DC MCB 1 and DC MCB 2, the strings, on. The RSD keeps the strings off until it gets its AC supply in Step 4.',
                    'Step 4: Power-up, AC side. Switch the utility main breaker at the MDP or meter on. Switch the grid MCB on, then the back-up MCB on: the ATS now feeds the home loads. Release the E-stop: the RSD gets 230V and the PV strings go live.',
                    'Step 5: LCD quick settings. On the inverter, go through Quick Settings one page at a time: safety code Philippines 60Hz, battery settings, working mode self-use, PV connect mode stand-alone, power limit, and the meter or CT test. Press Confirm on every page, or the default settings stay. Advanced Settings need a password; the initial password is 1111.',
                    'Step 6: CT test and battery check. Run the Meter/CT Assisted Test: tap Start Test and read the result. The built-in meter CT is 120A/40mA, so there is no CT ratio to set. Check that the battery BMS communication is OK.',
                    'Step 7: SEMS+ app, create your plant. Download SEMS+ (Android 7.0 or later, iOS 15.1 or later), register and log in. Tap Create Plant: enter the name, the address and the capacity, 9.10 kWp, then tap Done. Tap Add Device: scan the inverter serial number, check the serial number and code, then tap Add Device.',
                    'Step 8: Wi-Fi dongle online. Go to Services, Local Access, Bluetooth, Search Device, and pick your inverter by its serial number. In Network Configuration, switch WLAN on, choose your 2.4 GHz Wi-Fi and enter the password. When the WLAN detection is OK, the dongle LED goes steady. You are online.',
                    'Step 9: Done, the system is running. Check the live PV, battery, grid and load values in SEMS+. Close the enclosure door and the cable tray cover. Hand over: show the owner the E-stop and the SEMS+ app.',
                    'Your solar PV system is online. The DIY tutorial is complete, Parts 1 to 4. Free technical support for our clients: if you need help, call 0969 471 2098, and our engineers will assist you.',
                ]],
        ];
    }

    /** The video player for one part, or null while its link is not set yet. */
    public static function player(string $key, string $title): ?array
    {
        $url = trim(PageText::get('tutorial.video.'.$key.'.link'));

        return $url !== '' ? VideoEmbed::fromUrl($url, $title) : null;
    }

    /** @return list<string> */
    private static function part1(bool $eastWest): array
    {
        return [
            $eastWest ? 'Part 1: mounting the solar panels on an east-west roof. System: 6kW GoodWe hybrid, 14 × Jinko 650W solar panels, 9.10 kWp.' : 'Part 1: mounting the solar panels on a south-facing roof. System: 6kW GoodWe hybrid, 14 × Jinko 650W solar panels, 9.10 kWp.',
            'Step 1: L-feet. Fix three L-feet per railing, in line for each rail. Seal every roof penetration so it is watertight.',
            'Step 2: Railings. Use three railings per panel row; two railings is also an option. Join the 2.4-meter railings with splices, and keep them straight and level.',
            'Step 3: MC4 first, then lay the panel. Connect the new panel\'s MC4 connector to the previous panel: plus to minus, in series. Push until it clicks, then lay the panel on the rails.',
            $eastWest
                ? 'Step 4: String 1, 7 panels, east side. Repeat for all seven panels on the east-facing roof to make one series string. Use mid clamps between the panels and end clamps at both ends.'
                : 'Step 4: String 1, 7 panels. Repeat for all seven panels to make one series string. Use mid clamps between the panels and end clamps at both ends.',
            'Step 5: End clamps and mid clamps. End clamps hold the first and last panel of each row. Mid clamps hold two panels at once. Tighten them to the torque in the manual.',
            $eastWest
                ? 'Step 6: String 2, 7 panels, west side. Follow the same steps for seven panels on the west-facing roof, at a 15-degree tilt. String 1 faces east and String 2 faces west. In total: 14 modules, 9.10 kWp.'
                : 'Step 6: String 2, 7 more panels. Follow the same steps for the next seven panels on the upper rails. Both rows face south, with a 30 to 40 centimeter walkway between them for maintenance. In total: 14 modules, 9.10 kWp.',
            $eastWest
                ? 'Step 7: 2 strings of 7. String 1 on the east and String 2 on the west have seven panels each, in series. Label the free plus and minus of each string. Because they face east and west, each string goes on its own MPPT: PV1 and PV2. Per string: Voc 351.8 V, Vmp 298.0 V, Imp 15.27 A.'
                : 'Step 7: 2 strings of 7. String 1 and String 2 have seven panels each, in series. Each string ends with one free plus and one free minus: label them. Per string: Voc 351.8 V, Vmp 298.0 V, Imp 15.27 A.',
            'Step 8: Grounding. Fix a ground lug on every railing and bond all the railings with green and yellow ground wire. Run the ground wire together with the PV cables, down to the RSD and on to the DC enclosure. It lands on the PE bar, the main ground, in the DC enclosure, so there is no potential difference.',
            $eastWest
                ? 'Step 9: PV cables down to the RSD. The west string cables cross the ridge to the east side. All four PV cables and the ground wire then go inside one 32mm HDPE conduit. The conduit runs to the RSD, mounted high on the gable wall nearest both arrays. Both strings land on the PV IN of the string-level RSD, the Projoy PEFS-EL40-4-P2.'
                : 'Step 9: PV cables down to the RSD. Lay the four PV cables: S1 plus, S1 minus, S2 plus and S2 minus. Put them, together with the ground wire, inside one 32mm HDPE conduit. The conduit runs to the RSD, mounted high on the wall nearest the array. Both strings land on the PV IN of the string-level RSD, the Projoy PEFS-EL40-4-P2.',
            'Next, in Part 2: the E-stop and RSD supply, the DC MCBs and DC SPDs, the MPPT inputs, and the battery with the DC MCCB.',
        ];
    }
}
