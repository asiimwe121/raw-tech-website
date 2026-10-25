# RAW Technology chatbot answers
# Hand-written answers the chatbot uses FIRST, before it searches knowledge.md.
# Everything here comes from the website. Edit freely; no code changes needed.
#
# Format of each block:
#   ### short-id
#   Q: a way a visitor might ask it            (add as many Q: lines as you like)
#   KEYS: extra words, phrases, slang          (optional, comma separated)
#   HANDOFF: yes                               (optional: also offer the human team)
#   A: the answer (plain text; can continue on the next lines until the next block)
# Placeholders: {EMAIL} {PHONE} {ADDRESS} are filled from config.php / defaults.

### overview
Q: what does RAW Technology do
Q: what services do you offer
Q: what products do you have
Q: what can you help me with
Q: tell me about your company services
KEYS: offer, sell, solutions, products, services, what is raw, what do you do, what do you sell, what do you offer, what do you provide
A: RAW Technology is a Kampala-based company with three solutions, each with its own dashboard:
- GPS fleet tracking and telematics: see every vehicle live on one map, get zone alerts, and watch routes, fuel, driver behaviour and more.
- IoT connectivity: SIMs, private APNs and global roaming for your devices, managed from one login.
- WiFi hotspot management (DripZone): vouchers, captive portals, billing and agents to run and earn from hotspots.
Which one are you interested in?

### gps-overview
Q: tell me about GPS fleet tracking
Q: what is fleet management
Q: how does vehicle tracking work
Q: what is telematics
KEYS: gps, fleet, telematics, tracking solution, track vehicles
A: Our GPS and telematics platform puts every vehicle on one live map. You get an alert the moment a vehicle enters or leaves a zone, and you can keep an eye on routes, ETAs, fuel use and driver behaviour to cut costs and keep drivers safe. It covers vehicle tracking, route optimisation, fuel, temperature and weight monitoring, driver behaviour, eco driving, asset finance tracking and insurance data. Which part matters most to you?

### gps-vehicle-tracking
Q: can I track my car
Q: can you track my truck
Q: what vehicles can you track
Q: can I see my vehicles live on a map
Q: do you track trailers and machinery
KEYS: track car, track truck, lorry, van, bus, machinery, equipment, trailer, live location, real time location, vehicle tracking
A: Yes. You see the real-time location, speed and status of every car, truck and machine in your fleet on one dashboard, with trip history, geofences and instant alerts. It works for passenger cars through heavy-duty trucks and heavy machinery, and trackers can also go on trailers and equipment.

### gps-motorbike
Q: can you track motorbikes
Q: do you track boda boda
Q: can I track a motorcycle
KEYS: motorbike, motorcycle, boda, bodaboda, bike
HANDOFF: yes
A: Our trackers cover cars, trucks, heavy machinery, trailers and equipment. I don't see motorbikes listed specifically on our website, so I'd rather not promise it. Our team can confirm quickly and recommend the right tracker.

### gps-geofence
Q: can I get alerts when a vehicle leaves an area
Q: what is a geofence
Q: how do zone alerts work
KEYS: geofence, geofencing, zone, boundary, alert, notification, leaves, enters, depot
A: You draw a virtual zone around depots, warehouses, customer sites or restricted areas, and you get an instant alert whenever a vehicle enters or leaves. Every alert shows the vehicle, the time, its speed and heading, so dispatch can react straight away.

### gps-fuel
Q: how can I stop fuel theft
Q: can I monitor fuel consumption
Q: my drivers are stealing fuel
Q: how do you detect fuel siphoning
KEYS: fuel, petrol, diesel, theft, stealing, siphon, drain, refuel, litre, consumption, tank, idling
A: Fuel monitoring tracks fuel levels and consumption per vehicle. Any fill-up or sudden drop in tank level is logged and flagged the moment it happens, so you catch theft, leaks and waste early. Fuel use is benchmarked by vehicle and by driver, and excess idling is measured against fuel burned so you can coach it. Heavy-duty or specialised vehicles may need extra fuel sensors.

### gps-temperature
Q: can you monitor temperature for refrigerated trucks
Q: do you support cold chain
Q: temperature sensors for fridge trucks
KEYS: temperature, cold chain, cold, fridge, refrigerated, freezer, reefer, spoil, perishable, vaccines
A: Yes. Live temperature sensors feed into the same dashboard as location and driver data, and you get an instant alert the moment a shipment drifts out of range. Every trip keeps a full temperature log from first mile to last, which you can review or export for audits and client checks.

### gps-weight
Q: can you detect overloaded trucks
Q: how does weight monitoring work
Q: axle weight sensors
KEYS: weight, overload, overloading, axle, load, weighbridge, fine, legal limit
A: Onboard weight sensors show gross and per-axle weight in real time, so you know a load is within the legal limit before the vehicle leaves the yard. Overload alerts help you avoid fines and reduce wear on tyres and suspension, without queuing at a weighbridge.

### gps-routes
Q: can you optimise my delivery routes
Q: does it plan the shortest route
Q: automatic rerouting when there is traffic
KEYS: route, routes, optimisation, optimization, traffic, delivery, multi-stop, eta, dispatch, planning
A: Route optimisation plans the fastest realistic route for each vehicle using live traffic, multi-stop sequencing and geofenced zones. If traffic, weather or a closed road threatens the plan, the route adjusts itself before the driver falls behind. The result is fewer kilometres and more deliveries.

### gps-driver-behaviour
Q: can I monitor my drivers
Q: how do you score driver behaviour
Q: what is the safe driver score
Q: do you have dashcams
KEYS: driver, drivers, behaviour, behavior, speeding, harsh braking, cornering, score, dashcam, camera, video, collision, coaching, distraction
A: Yes. Sensors flag harsh braking, speeding, sharp cornering and collision events, and machine learning turns them into a Safe Driver Score per driver that is fair and explainable. Drivers and managers get coaching tips, not just a number. An AI dashcam can also detect harsh braking, speeding, distraction and rapid acceleration and sync each event to secure cloud storage, all shown in one driver scorecard.

### gps-eco
Q: how can I reduce fuel use and emissions
Q: what is eco driving
KEYS: eco, emissions, idling, green, carbon, save fuel
A: Eco Driving gives drivers real-time coaching on acceleration, braking and idling. Onboard sensors read how the vehicle is driven, so drivers get in-trip feedback that trims fuel waste and emissions, and the trends roll up into an emissions picture per vehicle and per driver.

### gps-asset-finance
Q: do you work with banks and lenders
Q: how can a lender track financed vehicles
Q: asset finance tracking
Q: can I repossess a vehicle if the borrower defaults
KEYS: bank, banks, lender, lenders, microfinance, leasing, loan, lease, financed, repossession, recovery, asset finance, borrower
A: Yes. For banks, microfinance institutions, leasing companies and fleet financiers, RAW ties GPS tracking to the loan or lease record, so every financed asset stays visible and recoverable. A tracker is linked to the contract, not just the vehicle. Lenders get automated monthly location and utilisation reports, instant alerts when a financed unit leaves an agreed zone or goes dark, and a documented movement history that stands up when a claim or repossession goes to court.

### gps-stolen-vehicle
Q: what happens if a financed vehicle is stolen
Q: can you help recover a stolen vehicle
KEYS: stolen, theft, steal, recover, recovery, tamper
A: Geofence and tamper alerts notify the lender the moment the vehicle leaves an agreed zone or goes dark, and the recorded movement history supports both the recovery effort and the insurance claim that follows.

### gps-insurance
Q: do you work with insurance companies
Q: can tracking reduce my insurance premium
Q: what is usage based insurance
KEYS: insurance, insurer, insurers, premium, claims, underwriting, usage-based, insurtech, discount, policy
A: Yes. RAW connects to an insurer's own policy platform through an API and keeps logging speed, cornering and braking while the policy is live. That data prices the policy fairly at the start and lets claims be settled on facts, not the driver's account. Many insurers price tracked, financed vehicles differently because the risk is easier to verify; the exact discount depends on the insurer.

### gps-hardware
Q: will I need extra hardware
Q: what trackers do you use
Q: do you supply the GPS device
KEYS: hardware, tracker, trackers, device, accessory, sensors, installation, equipment
A: Our trackers are rugged, tested units with a range of accessories, and some have run reliably in the field for over a decade. Sometimes a vehicle needs an extra tracker or accessory fitted, for example fuel, temperature or weight sensors for heavy-duty or specialised vehicles; that is a one-time cost. Our team can advise on the right setup for your fleet.

### gps-maintenance
Q: can it schedule vehicle maintenance
Q: how do I know when a vehicle needs service
KEYS: maintenance, service, servicing, inspection, wear, breakdown, downtime
A: Yes. Every trip adds to a picture of wear and tear, so you can schedule inspections and services around actual vehicle condition instead of guesswork, which cuts downtime and extends the life of each vehicle. Maintenance scheduling is part of the Growth plan.

### gps-pricing
Q: how much does GPS tracking cost
Q: what are your fleet tracking prices
Q: what are the gps plans
Q: how is fleet pricing calculated
KEYS: gps price, gps pricing, gps cost, fleet pricing, tracking cost, cost of tracker, price per vehicle, starter growth enterprise
HANDOFF: yes
A: GPS pricing is per vehicle, so the total grows with your fleet size, and larger fleets can get volume pricing. There are three plans:
- Starter: real-time GPS tracking, fleet dashboard, basic trip and mileage reports, up to 10 vehicle groups.
- Growth: everything in Starter plus route optimisation, fuel monitoring sensors, driver safety scoring and maintenance scheduling.
- Enterprise: everything in Growth plus AI video telematics, geofencing and automated alerts, multi-location management, API access and a dedicated advisor.
Heavy-duty vehicles may need extra sensors, and longer contracts can lower your monthly rate. Exact prices are quoted for your fleet through the "Get pricing" option, and our team can send you a quote.

### gps-trial
Q: do you have a free trial
Q: can I try it before buying
Q: is there a demo
KEYS: trial, free, demo, test, try, no credit card, evaluation
A: Yes, you can try the fleet tracking platform free for 14 days, with no credit card and no long-term contract, using the "Start free trial" option on our GPS pricing section. You can also ask for a demo built around your fleet.

### gps-calculator
Q: do you have a cost calculator
Q: how do I calculate total cost of ownership for my fleet
KEYS: calculator, tco, total cost of ownership, estimate, cost per vehicle
A: Yes, our GPS section has a Fleet TCO calculator. It estimates annual and lifetime total cost of ownership per vehicle and for your whole fleet, and it works in US dollars, Ugandan, Kenyan and Tanzanian shillings, euros or pounds.

### iot-overview
Q: tell me about IoT connectivity
Q: what is IoT connectivity
Q: what do you offer for IoT devices
KEYS: iot, m2m, connectivity, connected devices, internet of things
A: RAW IoT connectivity lets you manage SIMs, private APNs and roaming in a single login, with spend limits that stop surprise bills. You pay only for active SIMs and the data you use, on one transparent invoice, with no roaming charges and no lock-in, whether you have 500 or 50,000 devices. You can monitor signal, uptime and battery for every device, and fix issues yourself without waiting on a carrier support ticket. Would you like to hear about SIMs, private APN, roaming or plans?

### iot-sims
Q: what kind of SIM cards do you offer
Q: which networks do the SIMs support
Q: do you supply IoT SIMs
KEYS: sim, sims, sim card, simcard, 2g, 3g, lte, 4g, 5g, nb-iot, carrier, network, supply
A: RAW supplies IoT SIMs fast across all major mobile networks, backed by Tier-1 technical support. They support 2G, 3G, LTE, 5G and NB-IoT for IoT, M2M, data devices, fintech and POS, smart security and employee connectivity. You can choose the SIM type and network for each project with no lock-in to a single carrier, and you can change them as you grow.

### iot-sim-management
Q: how do I manage my SIMs
Q: can I activate and suspend SIMs online
Q: what is the SIM management platform
KEYS: manage, management, activate, suspend, dashboard, bulk, rawswitch, console, platform
A: From one dashboard you can activate, suspend and monitor every SIM across every device and country. You can turn SIMs on or off in bulk, group them by fleet, region or device type, and get notified when a SIM goes offline or usage spikes. There are no long-term contracts and no credit vetting; add or suspend SIMs as needed.

### iot-prepaid
Q: do you have business prepaid SIMs
Q: can SIMs top up automatically
Q: how does prepaid data work
KEYS: prepaid, top up, topup, recharge, airtime, bundle, balance
A: Yes. RAWSwitch keeps an eye on every prepaid SIM balance and, when a SIM runs low, loads more data or airtime automatically based on a threshold you set. You can also recharge a single SIM, a group or a whole fleet by hand, choose any network, and build your own data bundles. There is no cap on the number of devices on the account.

### iot-apn
Q: what is a private APN
Q: do you offer private networks for devices
Q: can I keep my device traffic off the public internet
KEYS: apn, private apn, private network, vpn, firewall, ipsec, secure, security
A: A private APN is a fully managed, dedicated path for your devices' traffic, kept off the public internet. RAW handles the setup, routing and security as a service, so you go live fast on major mobile networks. You can route traffic straight to your private network or add firewalling and VPN routing on top.

### iot-roaming
Q: does it work in other countries
Q: does your SIM work in Kenya
Q: can I use the SIM across borders
Q: which countries do you cover
KEYS: roaming, global, international, abroad, border, countries, country, coverage, kenya, tanzania, rwanda, congo, ghana, nigeria, travel, steered
HANDOFF: yes
A: Yes. The same SIM and dashboard extend to 200+ countries and 700+ cellular networks, with dual-network coverage in most countries. Devices pick the strongest available network, with no steered connections and no shock roaming charges, and pay-as-you-go rates apply the same way abroad as at home. If you need a specific country or network confirmed, our team can check it for you.

### iot-plans
Q: what are the IoT plans
Q: how much do IoT SIMs cost
Q: iot pricing
Q: what is included in the sandbox plan
KEYS: iot price, iot pricing, sim price, sim cost, sandbox, pro, fleet plan, enterprise, data plan, data credit
HANDOFF: yes
A: There are four IoT data plans:
- Sandbox: customised testing with all features, unlimited testing, up to 100 free SIMs, a 50 euro monthly data credit, the management platform, debugging tools, SoftSIM and email, chat and phone support.
- Pro: scale with global coverage, API and webhooks, Traffic Monitor, SoftSIM and email and chat support.
- Fleet: everything in Pro plus Magic Mode SIMs, signaling logs, cell tower location and phone support.
- Enterprise: everything in Fleet plus VPN and IPSec, cloud connectors, SSO and SAML, RAW eIM and remote profile management.
Prices are quoted for your project, so tell us your SIM and device numbers through "Get pricing" and our team will send an estimate.

### iot-esim
Q: do you support eSIM
Q: what is SoftSIM
Q: can I switch operators on devices already deployed
KEYS: esim, softsim, euicc, eim, profile, remote, operator, switch
A: Yes. RAW supports SoftSIM and remote SIM provisioning (RAW eIM), so you can switch operator profiles on devices already in the field. It works with every plan, or standalone with your own SIMs and connectivity.

### iot-byo-sim
Q: can I use my own SIMs
Q: do I have to replace my existing SIM cards
KEYS: existing sims, own sims, bring your own, byo, replace
A: Yes. RAWSwitch works with the SIMs you already have, so you can start without replacing a single card. Your existing SIMs, or new ones we supply, are provisioned on the right network and APN for each device.

### iot-data-management
Q: how do I control data usage and spend
Q: can I set data limits on SIMs
Q: how do I avoid bill shock
KEYS: data, usage, spend, limit, limits, pooled, shared, invoice, billing, bill shock, budget
A: Data is pooled across all SIMs and networks, so you share one allocation instead of managing a plan per device. You get detailed usage and spend reporting by SIM, device or fleet, can set limits and get notified before usage or spend crosses a threshold, and receive one invoice for the whole fleet with no hidden fees or markups.

### iot-troubleshooting
Q: how do I fix a device that is offline
Q: can I diagnose connectivity problems myself
Q: how do I monitor device signal and uptime
KEYS: troubleshoot, diagnose, debugging, offline, signal, uptime, battery, network management, failing, outage
A: Network-level data is available directly in the dashboard, so troubleshooting starts with facts. You can see connection status, signal and traffic the moment something changes, identify failing devices and resolve issues without escalating to a carrier or waiting on a support ticket.

### iot-getting-started
Q: how do I get started with IoT SIMs
Q: how do I order SIMs
Q: what do I need to begin
KEYS: start, getting started, begin, order, onboard, onboarding, setup, set up
HANDOFF: yes
A: Getting started has three steps. First, tell us your SIM count, devices and network needs; no long-term contract or credit vetting is required. Second, your existing SIMs, or new ones we supply, are provisioned on the right network and APN for each device. Third, you access the self-help platform straight away to monitor status, set spending rules and stay online.

### iot-pos
Q: can you connect POS terminals
Q: do you support card readers and tills
KEYS: pos, point of sale, till, card reader, payments terminal, fintech, shop, retail
A: Yes. RAW IoT SIMs connect POS terminals, card readers and the devices around them, so a dropped connection never turns into a lost sale. A SIM can be the main link or a backup to shop broadband, one SIM picks the strongest available network, and a private APN gives card and sales data its own path off the public internet. You can also get alerts when a till goes offline.

### iot-smart-metering
Q: can you connect smart meters
Q: do you support utility metering
KEYS: meter, meters, metering, smart meter, utilities, water, electricity, diesel meter
A: Yes. Water, electricity and diesel meters report over RAW IoT SIMs, so readings are collected automatically and nobody drives out to read a meter. A sudden spike, or a meter that stops reporting, raises an alert before it becomes a surprise bill, and meters in remote places connect over cellular with no local broadband line.

### iot-ev-chargers
Q: can you connect EV chargers
Q: do you track electric vehicles
KEYS: ev, electric, charger, chargers, charging, charge point
A: Yes. EV chargers report status, sessions and faults over RAW IoT SIMs, so they stay visible without relying on site Wi-Fi or a local broadband line. RAW can also track electric vehicles alongside the rest of your fleet and put EV and fuel-vehicle driving data in one report.

### iot-asset-tracking
Q: can I use your SIMs in my own trackers
Q: do you connect logistics assets
Q: IoT SIMs for trackers and telematics
KEYS: asset tracking, trailers, cargo, logistics, telematics units, depot, border
A: Yes. Trackers, telematics units, trailer sensors and onboard devices report over RAW IoT SIMs, managed from one dashboard and billed on one invoice. A single SIM keeps reporting when a vehicle moves between networks or borders, so a cross-border trip never means swapping SIMs or losing the feed.

### wifi-overview
Q: tell me about WiFi hotspot management
Q: what is DripZone
Q: how can I make money from WiFi
Q: how do I run a hotspot business
KEYS: wifi, wi-fi, hotspot, hotspots, dripzone, internet, monetise, monetize, revenue, wireless
A: DripZone is our WiFi hotspot management platform. You run your hotspot business from one dashboard: watch live sessions, peak hours and revenue across every site, and launch vouchers, captive portals and tiered pricing with no code. It includes a branded captive portal, voucher and session billing, an agent dashboard for resellers, and analytics, and it connects to your existing access points so you do not need to replace hardware.

### wifi-how-it-works
Q: how does the WiFi hotspot work for customers
Q: what does a user see when they connect
KEYS: how it works, flow, connect, login, redirect, splash
A: The user connects to your network and is redirected to your branded captive portal page. They choose a data plan, or enter a voucher code bought from you or one of your agents. After payment or voucher validation they are connected instantly, or they view a sponsored ad first if you use one.

### wifi-captive-portal
Q: can I brand the login page
Q: what is a captive portal
Q: can I build a splash page
KEYS: captive portal, portal, splash page, branded, logo, login page, custom
A: Yes. You can build a fully branded splash page in minutes with your logos, colours, images and custom fields, design a different page per location, and choose how people get online. No code is required.

### wifi-vouchers
Q: how do vouchers work
Q: can I sell WiFi vouchers
Q: can I create voucher batches
KEYS: voucher, vouchers, prepaid, codes, batch, redeem, session limit, bandwidth
A: Voucher management turns your hotspots into a recurring revenue stream with prepaid voucher codes. You can create batches in any value or duration, set pricing tiers and session or bandwidth limits, and track what has been sold, redeemed or expired.

### wifi-agents
Q: can resellers sell my vouchers
Q: what is the agent dashboard
Q: can I have agents and commissions
KEYS: agent, agents, reseller, resellers, commission, distribute, shopkeeper
A: Yes. Agents sign in to their own dashboard to sell and manage vouchers, within the limits and commissions you set, which extends your reach without extra overhead.

### wifi-payments
Q: which payment methods do you support for hotspot customers
Q: can customers pay with mobile money
Q: do you support MTN MoMo and Airtel Money
KEYS: payment, payments, pay, mobile money, momo, mtn, mpesa, m-pesa, airtel, paypal, stripe, paystack, card, billing
A: DripZone integrates with leading global and regional payment providers, so access gets paid for the way your customers already trust: MTN MoMo, M-PESA, PayPal, Stripe, Paystack and more.

### wifi-analytics
Q: can I see usage and revenue reports
Q: what analytics do you provide for hotspots
KEYS: analytics, reports, statistics, insight, traffic, usage, users, peak hours, revenue
A: You can monitor sales, users and hotspot performance across every location in real time from one dashboard, and understand traffic patterns and user behaviour across your hotspot network.

### wifi-pricing
Q: how much does WiFi hotspot management cost
Q: what are the WiFi plans
Q: how is WiFi billing priced
Q: dripzone pricing
KEYS: wifi price, wifi pricing, wifi cost, hotspot price, hotspot pricing, wifi plan, concurrent users, starter growth enterprise
A: There are three WiFi plans, all on the same platform:
- Starter: $25 / month, flat rate for up to 100 concurrent users. Includes 1 hotspot location, a branded splash page, voucher and session billing and email support.
- Growth: $100 / month plus $0.25 per user, for operators running multiple hotspots. Includes unlimited hotspot locations, unlimited APs and routers, and priority support.
- Enterprise: custom volume pricing, with a dedicated account manager, custom integrations and API limits, an uptime SLA with 24/7 support, and onboarding and data migration.
Your fee is based on the maximum number of users who can be online at the same time, rounded up to the nearest 100. Routers and locations are not metered. You can pay by Mobile Money, bank transfer or card.

### wifi-hotels
Q: can I offer WiFi to hotel guests
Q: my guests need internet in my hotel
KEYS: hotel, hotels, guest, guests, hospitality, lodge, guesthouse
A: Yes. DripZone turns guest WiFi into a branded amenity and a managed revenue channel for every property. It is easy for guests to join and simple to bill, and you can connect it to your existing access points.

### wifi-schools
Q: can schools and universities use it
Q: WiFi for a campus
KEYS: school, schools, university, campus, college, classroom, students
A: Yes. Schools and universities get managed campus WiFi with controlled access and limits, with consistent access and controls across campuses, buildings, classrooms and shared spaces.

### wifi-retail
Q: WiFi for my restaurant or cafe
Q: can I use hotspots in my shop
KEYS: restaurant, cafe, coffee, shop, store, retail, customers, promotions, loyalty
A: Yes. You can offer fast, branded in-store WiFi that supports promotions and repeat visits, with customer insights across every store or branch.

### wifi-isp
Q: is it suitable for an ISP or telecom
Q: can I use it to resell internet
KEYS: isp, isps, telecom, telecoms, operator, provider, resell, network operator
A: Yes. ISPs and telecoms use vouchers, agents and billing to monetise their network. You can run many hotspot locations from one account, with unique pricing, splash pages and settings per hotspot.

### wifi-public
Q: WiFi for airports, buses or public spaces
Q: can I use it for transport
KEYS: airport, airports, public, public spaces, bus, buses, train, ferry, terminal, passengers, community, estate
A: Yes. DripZone supports reliable, branded and measurable WiFi zones across public facilities and community spaces, and branded passenger WiFi with terminal-level controls for airports. It can also keep passengers connected across buses, trains, ferries, terminals, routes and stops.

### wifi-hardware
Q: do I need to buy special routers
Q: does it work with my existing access points
KEYS: router, routers, access point, access points, hardware, equipment, mikrotik, ubiquiti, compatible
A: You can connect DripZone to your existing access points, so there is no need to replace your hardware. Nothing is charged per router, access point or hotspot location.

### about-company
Q: who is RAW Technology
Q: tell me about your company
Q: where did RAW Technology start
Q: how long have you been in business
KEYS: about, company, story, history, founded, started, years, experience, who are you, clients, customers
A: RAW Technology started in Kampala fitting GPS units into local delivery fleets. We are still headquartered in Kampala and now run tracking, IoT connectivity and WiFi hotspot management for lenders, transport operators and venues across Africa and beyond. We serve 500+ enterprise clients across the region, backed by 9+ years in the field, and we focus on alerting you when something needs action, not just showing a dot on a map.

### about-mission
Q: what is your mission and vision
Q: what are your values
KEYS: mission, vision, values, principles
A: Our vision is a connected future for all, to be a leading force in creating a digitally inclusive society. Our mission is to deliver transformative connectivity and reliable telematics services that empower businesses and communities with safety, operational efficiency and widespread digital access. Our values include innovation, integrity, customer-centricity, accessibility and digital inclusion, quality and reliability, and responsibility.

### about-team
Q: who runs the company
Q: who is the CEO
Q: who are the directors
Q: tell me about your team
KEYS: team, leadership, ceo, director, cto, managing partner, founder, management, staff, owner
A: Our leadership team includes Ddumba Andrew (Director), Nassali Martha (Managing Partner), Mukwaya Abbey (CTO) and Yeko Esther (Administrator). You can read more on our Who We Are page.

### about-careers
Q: are you hiring
Q: do you have job openings
Q: how can I work for RAW Technology
KEYS: job, jobs, career, careers, hiring, vacancy, vacancies, work, internship, recruitment
A: There are no open positions listed on our website right now, but we are growing across GPS tracking, IoT connectivity and WiFi hotspot management, and the Careers section is where new roles are posted. You are welcome to send your details to {EMAIL}.

### about-partners
Q: who are your partners and suppliers
Q: where do you get your trackers from
KEYS: partner, partners, supplier, suppliers, manufacturer, ecosystem, sourcing
A: We work with lenders and enterprise partners who use RAW Technology to secure and monitor their assets. We source trackers, sensors and access points from established manufacturers, so replacement parts are easy to find and field repairs are quick.

### about-countries
Q: which countries do you operate in
Q: do you serve customers outside Uganda
Q: do you work in Kenya and Tanzania
KEYS: operate, serve, africa, uganda, kenya, tanzania, rwanda, south sudan, congo, region, regional
HANDOFF: yes
A: RAW Technology is headquartered in Kampala, Uganda, and serves customers across Africa and beyond. Our contact form lists Uganda, Kenya, Tanzania, Rwanda, South Sudan and the Democratic Republic of Congo. For availability in a specific country, our team can confirm.

### contact
Q: how can I contact you
Q: what is your email
Q: what is your phone number
Q: where is your office
Q: where are you located
KEYS: contact, email, phone, telephone, call, whatsapp, address, office, location, located, reach, get in touch, visit, kampala
A: You can reach the RAW team by email at {EMAIL} or by phone on {PHONE}. Our office is at {ADDRESS}. You can also use the contact form on our website and a RAW advisor will follow up.

### demo-advisor
Q: can I talk to a sales advisor
Q: I want a demo
Q: can someone call me back
KEYS: sales, advisor, adviser, representative, callback, quote, proposal, meeting, book
HANDOFF: yes
A: Of course. A RAW advisor can build a plan around how you operate. Tell us a little about your fleet, devices or hotspots through the contact form on our website, or reach us at {EMAIL} or {PHONE}.

### support
Q: I have a problem with my account
Q: my tracker is not working
Q: I need technical support
Q: how do I report a fault
KEYS: support, problem, issue, fault, broken, not working, complaint, help, outage, error, bug, refund, invoice, dispute
HANDOFF: yes
A: I'm sorry you're having trouble. For account-specific issues and technical faults, our team can look into it directly: email {EMAIL} or call {PHONE}, and please include your company name and the device or account involved.

### contracts
Q: is there a long term contract
Q: can I cancel anytime
Q: do you require a credit check
KEYS: contract, lock-in, lockin, cancel, commitment, credit vetting, terms, agreement
HANDOFF: yes
A: It depends on the product. For IoT SIMs there are no long-term contracts and no credit vetting, and you can add or suspend SIMs as needed. For GPS tracking, longer contracts can lower your monthly rate, but you give up some flexibility. For anything specific to your agreement, our team can confirm.

### privacy
Q: what is your privacy policy
Q: how do you handle my data
KEYS: privacy, data protection, gdpr, personal data, terms of use, terms
A: When you submit a form on our website, your details are processed under RAW Technology's privacy policy, and you choose whether to subscribe to the newsletter. Our Privacy Policy and Terms of Use are linked in the footer of the website.
