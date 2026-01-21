@extends('layouts.app')

@section('title', 'Meraki Recording Studio')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-black text-white py-24 md:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="mb-8">
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-6" style="font-family: 'Playfair Display', serif; letter-spacing: -0.02em;">Meraki Recording Studio</h1>
            </div>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Passionately curated sound recording, mixing and music production studio
            </p>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-12 text-center" style="font-family: 'Playfair Display', serif;">About Us</h2>
            <div class="max-w-4xl mx-auto text-base md:text-lg text-gray-700 leading-relaxed space-y-6">
                <p>
                    Meraki is a passionately curated sound recording, mixing and music production studio, where our audio experts believe in pouring their heart and soul into crafting music, recording and editing with the aim of cultivating what's best for you! Every equipment in our studio has been hand-picked by love and precision by our experts which include the state of the art, latest hardware and software.
                </p>
                <p>
                    Our compact yet cozy space holds a recording room and a dynamic control room, where the magic is brewed! Apart from keeping you at the top of your game, Meraki provides a comprehensive list of services which includes but not limit to, recording, audio mixing and mastering, and sound editing.
                </p>
            </div>
        </div>
    </section>
    
    <!-- Divider -->
    <div class="border-t border-gray-200"></div>

    <!-- Powered By Section -->
    <section class="py-12 md:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl md:text-3xl font-bold mb-12 text-center" style="font-family: 'Playfair Display', serif;">Powered by</h2>
            <div class="border-t border-gray-200 mb-12"></div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 items-center justify-items-center opacity-70">
                <!-- Brand logos placeholder -->
                <div class="text-gray-600 text-sm font-medium">AMS Neve</div>
                <div class="text-gray-600 text-sm font-medium">UAD</div>
                <div class="text-gray-600 text-sm font-medium">Neve</div>
                <div class="text-gray-600 text-sm font-medium">SSL</div>
            </div>
        </div>
    </section>
    
    <!-- Divider -->
    <div class="border-t border-gray-200"></div>

    <!-- Services Section -->
    <section id="services" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-12 md:mb-16 text-center" style="font-family: 'Playfair Display', serif;">Services</h2>
            <div class="border-t border-gray-200 mb-12"></div>
            
            <div class="grid md:grid-cols-3 gap-10 md:gap-12">
                <!-- Recording -->
                <div class="text-center">
                    <div class="mb-6">
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-black rounded-full mx-auto flex items-center justify-center text-white text-2xl md:text-3xl font-bold">O</div>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Recording</h3>
                    <p class="text-gray-700 leading-relaxed text-sm md:text-base">
                        The studio is equipped with first-class Tube, Condenser and Dynamic microphones with <strong>AMS Neve 1073</strong> preamp and eight Unison™-enabled mic preamps from UAD, providing authentic emulations from Neve, API, Manley, SSL, and more. Meraki makes sure to acquaint you with professional experience by providing you with crystal clear recording.
                    </p>
                </div>
                
                <!-- Music Production -->
                <div class="text-center">
                    <div class="mb-6">
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-black rounded-full mx-auto flex items-center justify-center text-white text-2xl md:text-3xl font-bold">H</div>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Music Production</h3>
                    <p class="text-gray-700 leading-relaxed text-sm md:text-base">
                        Our engineers are musicians too, and are rehearsed in different genres of music. We are equipped to deal with various musical requirements such as TVC, Radio, Cover songs, Originals, Movie background, Foley, SFX and other commercial applications.
                    </p>
                </div>
                
                <!-- Mixing | Mastering -->
                <div class="text-center">
                    <div class="mb-6">
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-black rounded-full mx-auto flex items-center justify-center text-white text-2xl md:text-3xl font-bold">r</div>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Mixing | Mastering</h3>
                    <p class="text-gray-700 leading-relaxed text-sm md:text-base">
                        Our engineers are sonically and musically trained and our modest yet standalone studio is equipped with premium quality gears and equipments including <strong>Neve 8816 Summing Mixer</strong> and the most authentic analog emulations providing you with stunning analog sound and an industry standard output.
                    </p>
                </div>
            </div>
            
            <!-- Quote -->
            <div class="mt-12 md:mt-16 text-center">
                <p class="text-lg md:text-xl italic text-gray-600 max-w-3xl mx-auto">
                    "Half of the <strong>story telling ability is</strong> sound" - Joe Herrington.
                </p>
            </div>
        </div>
    </section>
    
    <!-- Divider -->
    <div class="border-t border-gray-200"></div>

    <!-- Our Engineers Section -->
    <section id="team" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-center" style="font-family: 'Playfair Display', serif;">Our Engineers</h2>
            <p class="text-center text-gray-600 mb-4">Meet our team of sound engineers, ready to carve your ideas into music</p>
            <div class="border-t border-gray-200 mb-12"></div>
            
            <div class="grid md:grid-cols-2 gap-8 md:gap-12 max-w-5xl mx-auto">
                <!-- Siddharth Mitra -->
                <div class="bg-white border border-gray-200 p-6 md:p-8">
                    <div class="mb-4">
                        <span class="text-xs text-gray-500 uppercase tracking-wide">Team Member</span>
                        <span class="text-xs text-gray-500 uppercase tracking-wide ml-4">About Me</span>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Siddharth Mitra</h3>
                    <p class="text-gray-700 leading-relaxed text-sm md:text-base">
                        A graduate from AAT Mumbai (formerly SAE) and a freakishly ingenious mind, we don't call Siddharth a perfectionist, just for the heck of it. He strives to achieve the impeccable and would sit in a chair for 12 hours straight, if he's not satisfied with the output. While some call him dedicated, others think he might just be a creative maniac. He excels in drums with a Trinity Grade 4 certificate from Delhi School of Music and wouldn't fail to show off his avid multi-instrumental knowledge across the room. In his free time, you would definitely find him chasing after some dogs and feeding them!
                    </p>
                </div>
                
                <!-- Arrindamm Banerjii -->
                <div class="bg-white border border-gray-200 p-6 md:p-8">
                    <div class="mb-4">
                        <span class="text-xs text-gray-500 uppercase tracking-wide">Team Member</span>
                        <span class="text-xs text-gray-500 uppercase tracking-wide ml-4">About Me</span>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Arrindamm Banerjii</h3>
                    <p class="text-gray-700 leading-relaxed text-sm md:text-base">
                        With great power, comes great responsibility. The same goes with our audio production expert Arrindamm. Arrindamm has a keen ear when it comes to music or audio and would be more than happy to point out even the Lilliputian audio glitch and then simultaneously work on it. All thanks to his intensive and comprehensive audio engineering cogitation from SACAC, Delhi. He holds an ABRSM Grade 3 in piano and a Grade 4 certificate in Music theory. When Arrindamm is not extensively working on your project, he's absolutely napping.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Divider -->
    <div class="border-t border-gray-200"></div>

    <!-- Our Studio Section -->
    <section id="studio" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-center" style="font-family: 'Playfair Display', serif;">Our Studio</h2>
            <p class="text-center text-gray-600 mb-4">Explore our cozy studio</p>
            <div class="border-t border-gray-200 mb-12"></div>
            
            <div class="grid md:grid-cols-3 gap-6 md:gap-8">
                <!-- Studio A -->
                <div class="bg-gray-50 border border-gray-200 overflow-hidden">
                    <div class="h-48 md:h-64 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500 text-sm">Studio Image</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg md:text-xl font-bold mb-2" style="font-family: 'Playfair Display', serif;">Studio A</h3>
                        <p class="text-gray-600 text-sm">Control Room</p>
                    </div>
                </div>
                
                <!-- Studio B -->
                <div class="bg-gray-50 border border-gray-200 overflow-hidden">
                    <div class="h-48 md:h-64 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500 text-sm">Studio Image</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg md:text-xl font-bold mb-2" style="font-family: 'Playfair Display', serif;">Studio B</h3>
                        <p class="text-gray-600 text-sm">Recording Room</p>
                    </div>
                </div>
                
                <!-- Lounge -->
                <div class="bg-gray-50 border border-gray-200 overflow-hidden">
                    <div class="h-48 md:h-64 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500 text-sm">Studio Image</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg md:text-xl font-bold mb-2" style="font-family: 'Playfair Display', serif;">Lounge</h3>
                        <p class="text-gray-600 text-sm">Chill Space</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Divider -->
    <div class="border-t border-gray-200"></div>

    <!-- Our Clients Section -->
    <section id="our-clients" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-center" style="font-family: 'Playfair Display', serif;">Our Clients</h2>
            <p class="text-center text-gray-600 mb-4">Clients and brands we have worked for</p>
            <div class="border-t border-gray-200 mb-8"></div>
            <p class="text-center text-lg md:text-xl italic text-gray-600 mb-12">
                "If I cannot fly, <strong>let me sing"</strong> - Stephen Sondheim
            </p>
            
            <!-- Client logos placeholder -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 opacity-70">
                <div class="bg-gray-50 border border-gray-200 p-6 md:p-8 rounded flex items-center justify-center h-24 md:h-32">
                    <span class="text-gray-400 text-xs md:text-sm">Client Logo</span>
                </div>
                <div class="bg-gray-50 border border-gray-200 p-6 md:p-8 rounded flex items-center justify-center h-24 md:h-32">
                    <span class="text-gray-400 text-xs md:text-sm">Client Logo</span>
                </div>
                <div class="bg-gray-50 border border-gray-200 p-6 md:p-8 rounded flex items-center justify-center h-24 md:h-32">
                    <span class="text-gray-400 text-xs md:text-sm">Client Logo</span>
                </div>
                <div class="bg-gray-50 border border-gray-200 p-6 md:p-8 rounded flex items-center justify-center h-24 md:h-32">
                    <span class="text-gray-400 text-xs md:text-sm">Client Logo</span>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Divider -->
    <div class="border-t border-gray-200"></div>

    <!-- Our Work Section -->
    <section id="our-work" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-center" style="font-family: 'Playfair Display', serif;">Our Work</h2>
            <p class="text-center text-gray-600 mb-4">Few Picks From Our <strong>Latest Releases</strong></p>
            <div class="border-t border-gray-200 mb-12"></div>
            
            <!-- Work showcase placeholder -->
            <div class="grid md:grid-cols-3 gap-6 md:gap-8">
                <div class="bg-gray-50 border border-gray-200 rounded h-48 md:h-64 flex items-center justify-center">
                    <span class="text-gray-500 text-sm">Work Sample</span>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded h-48 md:h-64 flex items-center justify-center">
                    <span class="text-gray-500 text-sm">Work Sample</span>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded h-48 md:h-64 flex items-center justify-center">
                    <span class="text-gray-500 text-sm">Work Sample</span>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Divider -->
    <div class="border-t border-gray-200"></div>

    <!-- Terms & Conditions Section -->
    <section id="terms" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-center" style="font-family: 'Playfair Display', serif;">Terms & Conditions</h2>
            <p class="text-center text-gray-600 mb-4">Please read all the T&C prior to make any bookings</p>
            <div class="border-t border-gray-200 mb-12"></div>
            
            <div class="max-w-4xl mx-auto space-y-8">
                <!-- Payments & Bookings -->
                <div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Payments & Bookings</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• Payment options include : Cash, UPI payments and online bank transfer. We do not accept payments through cheques.</li>
                        <li>• The studio rates including recording, music production, mixing and mastering are exclusive of taxes.</li>
                        <li>• Any claims or adjustments related to the final output of the audio must be presented to us in writing or via email within 5 days of invoice date.</li>
                    </ul>
                </div>
                
                <!-- Recording -->
                <div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Recording</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• Recording time is chargeable as per the desired booking time slot mentioned by the hirer</li>
                        <li>• Full Payment for recording sessions is to be paid 24 hours prior to commencement of the session and any extra recording time leftover should be paid after the session ends.</li>
                        <li>• Prices that include Audio Engineer depict that the engineer provided by Meraki Recording Studio runs the session. If you are supplying your own engineer, he/ she is to run the session, however, Meraki Recording Studio will still have a studio assistant on hand for introduction to studio equipment & workflow options and will be on standby within the facility. No recordings or associated files will be released before the final payments.</li>
                    </ul>
                </div>
                
                <!-- Mixing -->
                <div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Mixing</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• Mixing of a song (or number of songs) is to be paid 100% prior to commencement of the mixing process as per quoted mixing time.Artist can request small adjustments to the mix (such as vocal level etc.) this can be discussed with the engineer and are usually free of charge. However additional work will be charged at the normal mixing rate.</li>
                        <li>• Mixing time can vary from song to song depending on the project. Track count, instrument types, editing and various other factors can alter the amount of time required to complete a mix.</li>
                    </ul>
                </div>
                
                <!-- Cancellation -->
                <div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Cancellation</h3>
                    <h4 class="text-xl font-semibold mb-2">Recording:</h4>
                    <ul class="space-y-2 text-gray-700 mb-4">
                        <li>• A 24-hour cancellation policy applies to all recording session bookings. A minimum of 24 hours notice must be given before session start time to cancel or change a booking, full fee applies if cancelling within 24 hours of session start time. A cancellation with more than 24 hours notice will warrant a refund.</li>
                    </ul>
                    <h4 class="text-xl font-semibold mb-2">Mixing:</h4>
                    <ul class="space-y-2 text-gray-700">
                        <li>• There is no refund policy for mixing or editing.</li>
                    </ul>
                </div>
                
                <!-- Media & Backup -->
                <div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Media & Backup</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• Clients are welcome to bring a USB Hard Drive (formatted for Mac) for backup and archive purposes of Audio and Session files. At the completion of your project, any digital data created as part of your session will be stored for a period of 30 days as a courtesy, but is not considered fully backed up and safe until you as the hirer stores and retains a copy of the files.</li>
                        <li>• Meraki Recording Studio will not accept responsibility for lost files, this is the responsibility of the hirer. Time taken to transfer & backup files is charged at the usual studio rate.</li>
                        <li>• It is important to discuss recording format resolution (such as bit depth and sample rate) with the inhouse Engineer or Studio Assistant prior to commencing the session.</li>
                    </ul>
                </div>
                
                <!-- Studio Usage -->
                <div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Studio Usage</h3>
                    <p class="text-gray-700 mb-2">Please note : All areas of the Studios and rehearsal suites are covered by video surveillance. These general terms and conditions are for the Safety and Benefit of all who use the facilities. Any persons may be asked to leave and may be barred from our premises and facilities if they initiate or are involved in any of the following :</p>
                    <ul class="space-y-2 text-gray-700 list-decimal list-inside">
                        <li>Willful damage to any part of the interior or exterior of the building.</li>
                        <li>Graffiti to any part of the interior or exterior of the building.</li>
                        <li>Willful damage to studio equipment or hired equipment</li>
                        <li>Tampering, disabling or attempting to disable any Health & Safety equipment or fittings.</li>
                        <li>Physical / verbal abuse to staff or Meraki Recording Studio's guests and visitors.</li>
                        <li>Any activity that constitutes or is regarded as in breach of any part of these Terms and Conditions.</li>
                    </ul>
                    <p class="text-gray-700 mt-4">We let our facility out for shoots only after dicussing the project with the client.</p>
                    <p class="text-gray-700">The client takes full responsibility of all the people and property he or she brings into Meraki Recording Studio, and indemnifies us over any issues pertaining to copyright infringement.</p>
                    <p class="text-gray-700">We expect you to be respectful of our person and property and reserve the right to admission.</p>
                </div>
                
                <!-- Health & Safety -->
                <div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Health & Safety</h3>
                    <h4 class="text-xl font-semibold mb-2">Smoking:</h4>
                    <p class="text-gray-700 mb-4">Smoking anywhere on the premises is strictly forbidden. This applies to anything that can be smoked and includes but is not limited to, cigarettes, pipes, cigars and herbal cigarettes. This is in the interest of hygiene, safety and the health of other users of the studio, the company's employees and in compliance with legal requirements. Any client or client personnel wishing to smoke must do so strictly outside the premises.</p>
                    
                    <h4 class="text-xl font-semibold mb-2">Drugs & Alcohol:</h4>
                    <p class="text-gray-700">No drugs or alcohol are permitted on the premises at any time. If any person using or distributing drugs is found on the premises, law enforcement will be called immediately.</p>
                </div>
                
                <!-- Premises & Equipments -->
                <div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Premises & Equipments:</h3>
                    <h4 class="text-xl font-semibold mb-2">Equipments:</h4>
                    <p class="text-gray-700 mb-4">Meraki Recording Studio's equipments are not to be removed or reset without prior consultation with a Staff Member.</p>
                    
                    <h4 class="text-xl font-semibold mb-2">Eating:</h4>
                    <p class="text-gray-700 mb-4">The recreation area within Meraki Recording Studio will be open to members and their guests for consumption of food and drink. Food and drink is NOT allowed in any of the Recording or Rehearsal suites, bottled water is allowed only in locations where it cannot damage equipment if spilled.</p>
                    
                    <h4 class="text-xl font-semibold mb-2">Anti-Social Behaviour:</h4>
                    <p class="text-gray-700 mb-4">Our staff is here to help and support you. Verbal or physical abuse will not be tolerated and legal proceedings will be initiated against any offender.</p>
                    
                    <h4 class="text-xl font-semibold mb-2">Car Parking:</h4>
                    <p class="text-gray-700 mb-4">In the interests of all staff and visitors, please park sensibly and avoid blocking the main road. Guests are to use the street parking where available. Meraki Recording Studio is not responsible for any vehical damage or theft.</p>
                    
                    <h4 class="text-xl font-semibold mb-2">Session Times:</h4>
                    <p class="text-gray-700">The hirer and guests are expected to get in by the session start time and have already packed up and exited by the session end time.</p>
                </div>
            </div>
            
            <!-- Book Now Button -->
            <div class="text-center mt-12">
                <button id="book-now-btn" class="inline-block bg-black text-white px-8 py-3 md:py-4 rounded font-semibold hover:bg-gray-800 transition-colors text-sm md:text-base cursor-pointer">
                    Book Now!
                </button>
            </div>
            
            <!-- Quote -->
            <p class="text-center text-lg md:text-xl italic text-gray-600 mt-12">
                "If music be the <strong>food of love,</strong> play on" - William Shakespeare
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-12 text-center" style="font-family: 'Playfair Display', serif;">Contact Us</h2>
            <div class="max-w-2xl mx-auto">
                <div class="bg-gray-50 border border-gray-200 p-6 md:p-8 rounded">
                    <div class="space-y-6">
                        <div>
                            <h3 class="font-semibold mb-2 text-gray-900">Address</h3>
                            <p class="text-gray-700 text-sm md:text-base">B98 Basement, Sarvodaya Enclave, New Delhi - 110017</p>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-2 text-gray-900">Phone</h3>
                            <p class="text-gray-700 text-sm md:text-base">+91 9554337440</p>
                            <p class="text-gray-700 text-sm md:text-base">+91 9451080021</p>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-2 text-gray-900">Email</h3>
                            <p class="text-gray-700 text-sm md:text-base">merakistudios01@gmail.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Modal -->
    <div id="booking-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <!-- Modal Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" id="modal-backdrop"></div>
        
        <!-- Modal Content -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <!-- Modal Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h2 class="text-2xl md:text-3xl font-bold" style="font-family: 'Playfair Display', serif;">Book Your Session</h2>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="p-6 md:p-8">
                    <div class="space-y-6">
                        <!-- Contact Information -->
                        <div class="bg-gray-50 border border-gray-200 p-4 md:p-6 rounded mb-6">
                            <h3 class="text-lg font-semibold mb-4 text-gray-900">Contact Us</h3>
                            <div class="space-y-3 text-sm md:text-base">
                                <div>
                                    <span class="font-medium text-gray-900">Phone:</span>
                                    <p class="text-gray-700">+91 9554337440</p>
                                    <p class="text-gray-700">+91 9451080021</p>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-900">Email:</span>
                                    <p class="text-gray-700">merakistudios01@gmail.com</p>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-900">Address:</span>
                                    <p class="text-gray-700">B98 Basement, Sarvodaya Enclave, New Delhi - 110017</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Booking Form -->
                        <form id="booking-form" method="POST" action="{{ route('booking.submit') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                                <input type="text" id="name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-black focus:border-black outline-none">
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-black focus:border-black outline-none">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                                <input type="tel" id="phone" name="phone" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-black focus:border-black outline-none">
                            </div>
                            
                            <div>
                                <label for="service" class="block text-sm font-medium text-gray-700 mb-2">Service Type *</label>
                                <select id="service" name="service" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-black focus:border-black outline-none">
                                    <option value="">Select a service</option>
                                    <option value="recording">Recording</option>
                                    <option value="music-production">Music Production</option>
                                    <option value="mixing">Mixing</option>
                                    <option value="mastering">Mastering</option>
                                    <option value="mixing-mastering">Mixing & Mastering</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Preferred Date *</label>
                                <input type="date" id="date" name="date" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-black focus:border-black outline-none">
                            </div>
                            
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Additional Details</label>
                                <textarea id="message" name="message" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-black focus:border-black outline-none"></textarea>
                            </div>
                            
                            <div class="pt-4">
                                <button type="submit" class="w-full bg-black text-white px-6 py-3 rounded font-semibold hover:bg-gray-800 transition-colors">
                                    Submit Booking Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Modal JavaScript -->
    <script>
        const bookNowBtn = document.getElementById('book-now-btn');
        const bookingModal = document.getElementById('booking-modal');
        const closeModal = document.getElementById('close-modal');
        const modalBackdrop = document.getElementById('modal-backdrop');
        const bookingForm = document.getElementById('booking-form');

        // Open modal
        bookNowBtn.addEventListener('click', function() {
            bookingModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        });

        // Close modal
        function closeBookingModal() {
            bookingModal.classList.add('hidden');
            document.body.style.overflow = ''; // Restore scrolling
        }

        closeModal.addEventListener('click', closeBookingModal);
        modalBackdrop.addEventListener('click', closeBookingModal);

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !bookingModal.classList.contains('hidden')) {
                closeBookingModal();
            }
        });

        // Handle form submission
        bookingForm.addEventListener('submit', function(e) {
            // Let form submit naturally, just close modal
            closeBookingModal();
        });
    </script>
@endsection
