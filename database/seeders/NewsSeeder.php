<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@alumni.test')->first();
        $operator = User::where('email', 'operator@alumni.test')->first();

        if (! $admin || ! $operator) {
            return;
        }

        $articles = [
            // School (8)
            [
                'title' => 'School Graduation Ceremony 2026',
                'category' => 'school',
                'excerpt' => 'Annual graduation ceremony for the class of 2026 will be held at the school auditorium.',
                'content' => '<p>We are pleased to announce the annual graduation ceremony for the class of 2026. The event will be held at the school main auditorium on June 30, 2026, starting at 9:00 AM.</p><p>All graduates are required to attend the rehearsal on June 29, 2026, at 2:00 PM. Please bring your academic gown and cap.</p><p>Family members are welcome to attend. Each graduate may bring up to four guests. Please RSVP through the alumni portal.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'New Computer Laboratory Inauguration',
                'category' => 'school',
                'excerpt' => 'The school has officially opened a new state-of-the-art computer laboratory.',
                'content' => '<p>On May 15, 2026, the school officially inaugurated a new computer laboratory equipped with 50 high-performance workstations, 3D printers, and VR equipment.</p><p>The laboratory was made possible through a generous donation from the alumni association and corporate partners. The facility will serve students in computer science, engineering, and digital arts programs.</p><p>The laboratory is open to alumni for research and project collaboration on weekends by appointment.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(12),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Academic Calendar 2026/2027 Released',
                'category' => 'school',
                'excerpt' => 'The academic calendar for the upcoming year has been published.',
                'content' => '<p>The academic calendar for the 2026/2027 academic year has been officially released. Key dates include:</p><ul><li>First Semester: August 1 - December 20, 2026</li><li>Mid-term Break: October 15-17, 2026</li><li>Second Semester: January 5 - May 30, 2027</li><li>Final Examinations: June 1-15, 2027</li></ul><p>Please plan your activities accordingly. The full calendar is available on the school website.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(20),
                'author_id' => $operator->id,
            ],
            [
                'title' => 'School Library Renovation Complete',
                'category' => 'school',
                'excerpt' => 'The school library has been renovated with modern facilities and expanded collections.',
                'content' => '<p>The school library renovation project has been completed after three months of construction. The renovated library features modern study spaces, digital resource centers, and an expanded collection of over 50,000 books and digital resources.</p><p>New additions include collaborative study rooms, a media production studio, and a quiet reading zone. The library is now open to alumni for reference and research purposes.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(30),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Student Achievement in National Science Olympiad',
                'category' => 'school',
                'excerpt' => 'Our students won 3 gold medals at the National Science Olympiad.',
                'content' => '<p>We are proud to announce that our students have achieved outstanding results at the National Science Olympiad 2026, winning 3 gold medals, 5 silver medals, and 7 bronze medals.</p><p>The gold medalists are:</p><ul><li>Ahmad Rizki - Physics</li><li>Sarah Putri - Chemistry</li><li>Budi Santoso - Biology</li></ul><p>This achievement reflects the dedication of our students and teachers. We congratulate all participants on their excellent performance.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(7),
                'author_id' => $operator->id,
            ],
            [
                'title' => 'Campus Safety Protocol Update',
                'category' => 'school',
                'excerpt' => 'Important updates to campus safety protocols for all visitors.',
                'content' => '<p>Effective immediately, all visitors to the school campus must follow the updated safety protocols:</p><ul><li>Register at the security checkpoint upon arrival</li><li>Wear visitor identification badge at all times</li><li>Follow designated visitor pathways</li><li>Check out at the security checkpoint upon departure</li></ul><p>These protocols are designed to ensure the safety and security of all students, staff, and visitors. We appreciate your cooperation.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(15),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'School Basketball Team Wins Regional Championship',
                'category' => 'school',
                'excerpt' => 'Our basketball team has won the regional high school championship.',
                'content' => '<p>Congratulations to our school basketball team for winning the Regional High School Championship 2026! The team defeated three rival schools in the knockout rounds to claim the title.</p><p>Team captain Andi Wijaya was named Most Valuable Player of the tournament. The team will represent the region at the national championships next month.</p><p>We wish them the best of luck at the national level.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'author_id' => $operator->id,
            ],
            [
                'title' => 'Infrastructure Development Report Q1 2026',
                'category' => 'school',
                'excerpt' => 'Summary of infrastructure developments completed in the first quarter.',
                'content' => '<p>The school has completed several infrastructure development projects in Q1 2026:</p><ul><li>New sports complex construction (90% complete)</li><li>Solar panel installation on main buildings</li><li>Wi-Fi network upgrade to fiber optic</li><li>Parking lot expansion (50 new spaces)</li></ul><p>Total investment in infrastructure: Rp 15 billion. These improvements will enhance the learning environment for current and future students.</p>',
                'status' => 'draft',
                'published_at' => null,
                'author_id' => $admin->id,
            ],
            // Alumni (8)
            [
                'title' => 'Alumni Reunion 2026 - Save the Date',
                'category' => 'alumni',
                'excerpt' => 'The annual alumni reunion will be held on August 15, 2026.',
                'content' => '<p>Dear Alumni,</p><p>We are excited to announce that the Annual Alumni Reunion 2026 will be held on Saturday, August 15, 2026, at the school campus.</p><p>This year\'s theme is "Reconnecting, Rebuilding, Rising Together." The event will feature:</p><ul><li>Campus tour and nostalgic walk</li><li>Class photo sessions</li><li>Networking dinner</li><li>Live entertainment</li></ul><p>Early bird registration is now open through the alumni portal. Register before July 15 to receive a special commemorative gift.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Alumni Network Platform Launch',
                'category' => 'alumni',
                'excerpt' => 'We are launching a new digital platform for alumni networking.',
                'content' => '<p>We are thrilled to announce the launch of our new Alumni Network Platform. This digital platform is designed to connect alumni from all graduation years.</p><p>Features include:</p><ul><li>Professional networking and mentorship matching</li><li>Job board exclusively for alumni</li><li>Event calendar and RSVP system</li><li>Discussion forums by industry and interest</li><li>Photo and memory sharing</li></ul><p>Create your profile today and start connecting with fellow alumni!</p>',
                'status' => 'published',
                'published_at' => now()->subDays(10),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Alumni Entrepreneurship Workshop',
                'category' => 'alumni',
                'excerpt' => 'Free entrepreneurship workshop exclusively for alumni members.',
                'content' => '<p>The Alumni Association is organizing a free entrepreneurship workshop for all alumni members. The workshop will cover:</p><ul><li>Business plan development</li><li>Financial management basics</li><li>Marketing and digital presence</li><li>Funding and investment strategies</li></ul><p>Date: July 20, 2026<br>Time: 9:00 AM - 4:00 PM<br>Venue: School Conference Hall</p><p>Limited to 50 participants. Register through the alumni portal.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(8),
                'author_id' => $operator->id,
            ],
            [
                'title' => 'Alumni Scholarship Fund Update',
                'category' => 'alumni',
                'excerpt' => 'The alumni scholarship fund has disbursed Rp 500 million to deserving students.',
                'content' => '<p>We are pleased to report that the Alumni Scholarship Fund has disbursed Rp 500 million in scholarships to 100 deserving students for the 2026 academic year.</p><p>The fund, supported by alumni donations, aims to provide financial assistance to talented students from economically disadvantaged backgrounds.</p><p>We thank all alumni contributors for their generous support. If you would like to donate, please visit the alumni portal.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(25),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Alumni Career Fair 2026',
                'category' => 'alumni',
                'excerpt' => 'Annual career fair featuring top employers from various industries.',
                'content' => '<p>The Alumni Career Fair 2026 will be held on September 10, 2026, at the school sports complex. Over 50 companies from various industries will be participating.</p><p>Confirmed participants include companies from technology, finance, manufacturing, healthcare, and education sectors. On-the-spot interviews will be available.</p><p>Alumni from all graduation years are welcome to attend. Bring your updated resume and professional attire.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(4),
                'author_id' => $operator->id,
            ],
            [
                'title' => 'Alumni Sports Tournament Results',
                'category' => 'alumni',
                'excerpt' => 'Results from the annual alumni sports tournament held last weekend.',
                'content' => '<p>The Annual Alumni Sports Tournament 2026 was successfully held on June 20-21, 2026. Over 200 alumni participated in badminton, futsal, volleyball, and table tennis.</p><p>Champions:</p><ul><li>Badminton: Class of 2018</li><li>Futsal: Class of 2015</li><li>Volleyball: Class of 2019</li><li>Table Tennis: Class of 2020</li></ul><p>Thank you to all participants and organizers. See you next year!</p>',
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Mentorship Program - Call for Mentors',
                'category' => 'alumni',
                'excerpt' => 'We are looking for alumni volunteers to mentor current students.',
                'content' => '<p>The Alumni Mentorship Program is seeking volunteer mentors to guide current students in their career development. As a mentor, you will:</p><ul><li>Provide career guidance and advice</li><li>Share industry insights and experiences</li><li>Conduct monthly mentoring sessions</li><li>Help students with internship and job placement</li></ul><p>Time commitment: 2-3 hours per month. Applications are open until July 31, 2026.</p>',
                'status' => 'draft',
                'published_at' => null,
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Alumni Community Service Day',
                'category' => 'alumni',
                'excerpt' => 'Join us for a day of community service activities around the school area.',
                'content' => '<p>The Alumni Community Service Day will be held on July 25, 2026. Activities include:</p><ul><li>School area cleanup and beautification</li><li>Free health checkup for local residents</li><li>Donation drive for school supplies</li><li>Tree planting ceremony</li></ul><p>Meet at the school lobby at 7:00 AM. Lunch will be provided. Register through the alumni portal.</p>',
                'status' => 'archived',
                'published_at' => now()->subDays(45),
                'author_id' => $operator->id,
            ],
            // Event (7)
            [
                'title' => 'Annual School Fair 2026',
                'category' => 'event',
                'excerpt' => 'The biggest school event of the year featuring exhibitions, performances, and competitions.',
                'content' => '<p>The Annual School Fair 2026 will be held on August 8-9, 2026. This two-day event features:</p><ul><li>Student project exhibitions</li><li>Cultural performances</li><li>Food stalls and bazaar</li><li>Science and technology demonstrations</li><li>Art gallery</li><li>Live music performances</li></ul><p>Alumni are welcome to set up booths for their businesses. Contact the alumni association for booth registration.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(6),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Alumni Guest Lecture Series - Technology',
                'category' => 'event',
                'excerpt' => 'Alumni from the tech industry will share their experiences and insights.',
                'content' => '<p>The Alumni Guest Lecture Series kicks off with a technology-themed session. Join us for an inspiring talk by successful alumni in the tech industry.</p><p>Speakers:</p><ul><li>Dewi Kusuma (Class of 2010) - VP Engineering at TechCorp</li><li>Rahmat Hidayat (Class of 2012) - CTO at StartupX</li><li>Linda Sari (Class of 2015) - AI Research Lead at DeepTech</li></ul><p>Date: July 10, 2026<br>Time: 2:00 PM - 5:00 PM<br>Venue: School Auditorium</p>',
                'status' => 'published',
                'published_at' => now()->subDays(14),
                'author_id' => $operator->id,
            ],
            [
                'title' => 'Charity Gala Dinner',
                'category' => 'event',
                'excerpt' => 'Annual charity gala dinner to raise funds for the scholarship program.',
                'content' => '<p>Join us for the Annual Charity Gala Dinner on September 5, 2026, at the Grand Ballroom Hotel Nusantara.</p><p>Event highlights:</p><ul><li>Gala dinner with live orchestra</li><li>Auction of donated artworks</li><li>Keynote speech by prominent alumni</li><li>Entertainment and dancing</li></ul><p>Ticket price: Rp 1,500,000 per person. All proceeds go to the Alumni Scholarship Fund. Reserve your table now through the alumni portal.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(18),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Workshop: Digital Marketing for Small Business',
                'category' => 'event',
                'excerpt' => 'Learn digital marketing strategies to grow your small business.',
                'content' => '<p>The Alumni Association presents a hands-on workshop on digital marketing for small business owners and aspiring entrepreneurs.</p><p>Topics covered:</p><ul><li>Social media marketing strategies</li><li>Content creation and branding</li><li>Google Ads and Facebook Ads basics</li><li>Analytics and performance tracking</li></ul><p>Date: August 1, 2026<br>Time: 9:00 AM - 3:00 PM<br>Fee: Rp 250,000 (includes lunch and materials)</p><p>Limited to 30 participants. Register now!</p>',
                'status' => 'published',
                'published_at' => now()->subDays(9),
                'author_id' => $operator->id,
            ],
            [
                'title' => 'Alumni Photography Exhibition',
                'category' => 'event',
                'excerpt' => 'A curated photography exhibition featuring works by alumni photographers.',
                'content' => '<p>The School Art Gallery presents "Through Our Lenses," a photography exhibition featuring works by 20 alumni photographers.</p><p>The exhibition showcases photographs from around the world, capturing landscapes, portraits, street photography, and abstract compositions.</p><p>Exhibition period: July 15 - August 15, 2026<br>Venue: School Art Gallery<br>Opening reception: July 15, 6:00 PM</p><p>Free admission. All are welcome.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(22),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Leadership Summit 2026',
                'category' => 'event',
                'excerpt' => 'Annual leadership summit for alumni in management positions.',
                'content' => '<p>The Alumni Leadership Summit 2026 will bring together alumni in leadership and management positions for a day of learning and networking.</p><p>Keynote topics:</p><ul><li>Leading Through Change</li><li>Diversity and Inclusion in the Workplace</li><li>Sustainable Business Practices</li><li>The Future of Work</li></ul><p>Date: October 15, 2026<br>Venue: Convention Center<br>Fee: Rp 500,000</p>',
                'status' => 'archived',
                'published_at' => now()->subDays(60),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Cultural Night Celebration',
                'category' => 'event',
                'excerpt' => 'A celebration of cultural diversity through performances and exhibitions.',
                'content' => '<p>Join us for Cultural Night 2026, a celebration of the rich cultural diversity within our alumni community.</p><p>Program includes:</p><ul><li>Traditional dance performances</li><li>Live music from various genres</li><li>Cultural food exhibition</li><li>Traditional costume parade</li><li>Art and craft displays</li></ul><p>Date: August 22, 2026<br>Time: 5:00 PM - 10:00 PM<br>Venue: School Amphitheater</p>',
                'status' => 'draft',
                'published_at' => null,
                'author_id' => $operator->id,
            ],
            // Scholarship (7)
            [
                'title' => 'Scholarship Applications Now Open for 2026',
                'category' => 'scholarship',
                'excerpt' => 'Applications are now open for the 2026 Alumni Scholarship Program.',
                'content' => '<p>The 2026 Alumni Scholarship Program is now accepting applications. This program provides financial assistance to deserving students.</p><p>Eligibility criteria:</p><ul><li>Currently enrolled student</li><li>Minimum GPA of 3.5</li><li>Demonstrated financial need</li><li>Active in extracurricular activities</li></ul><p>Application deadline: August 31, 2026<br>Required documents: Academic transcript, recommendation letters, personal statement</p><p>Apply through the school portal.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(11),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Tech Industry Scholarship by Alumni',
                'category' => 'scholarship',
                'excerpt' => 'New scholarship fund launched by alumni working in the technology sector.',
                'content' => '<p>A group of alumni working in the technology industry has launched a new scholarship fund for students pursuing degrees in computer science, information technology, and related fields.</p><p>Scholarship details:</p><ul><li>Amount: Rp 25,000,000 per year</li><li>Duration: 4 years (undergraduate)</li><li>Number of recipients: 5 per year</li><li>Includes internship opportunities at partner companies</li></ul><p>Applications open September 1, 2026. Visit the alumni portal for details.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(16),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Sports Scholarship Recipients Announced',
                'category' => 'scholarship',
                'excerpt' => 'The recipients of the 2026 sports scholarship have been selected.',
                'content' => '<p>We are pleased to announce the recipients of the 2026 Alumni Sports Scholarship. This scholarship supports student-athletes who demonstrate both academic excellence and sporting achievement.</p><p>Recipients:</p><ul><li>Andi Pratama - Football (Class of 2027)</li><li>Rina Sari - Swimming (Class of 2028)</li><li>Dimas Nugroho - Basketball (Class of 2027)</li><li>Maya Putri - Badminton (Class of 2028)</li><li>Fajar Ramadhan - Athletics (Class of 2029)</li></ul><p>Each recipient receives Rp 15,000,000 for the academic year. Congratulations!</p>',
                'status' => 'published',
                'published_at' => now()->subDays(13),
                'author_id' => $operator->id,
            ],
            [
                'title' => 'Study Abroad Scholarship - Applications Closing Soon',
                'category' => 'scholarship',
                'excerpt' => 'Don\'t miss the opportunity to apply for the study abroad scholarship.',
                'content' => '<p>The Alumni Study Abroad Scholarship provides funding for outstanding students to pursue exchange programs at partner universities worldwide.</p><p>Partner universities:</p><ul><li>National University of Singapore</li><li>University of Melbourne</li><li>Tokyo Institute of Technology</li><li>Seoul National University</li></ul><p>Covering tuition, accommodation, and travel expenses. Application deadline: July 31, 2026.</p><p>Required: IELTS/TOEFL score, academic transcript, study plan, and recommendation letters.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Research Grant for Graduate Students',
                'category' => 'scholarship',
                'excerpt' => 'New research grant available for alumni pursuing graduate studies.',
                'content' => '<p>The Alumni Research Grant program provides funding for alumni who are currently pursuing master\'s or doctoral degrees. The grant supports research in science, technology, engineering, and social sciences.</p><p>Grant amount: Up to Rp 50,000,000 per project<br>Duration: 12-24 months<br>Application deadline: October 31, 2026</p><p>Submit your research proposal through the alumni portal. A review committee will evaluate proposals based on merit, feasibility, and impact.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(28),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Vocational Training Scholarship Program',
                'category' => 'scholarship',
                'excerpt' => 'Scholarship for vocational training programs in partnership with industry.',
                'content' => '<p>In collaboration with leading industry partners, the Alumni Association offers scholarships for vocational training programs. This initiative aims to provide practical skills to students and young alumni.</p><p>Available programs:</p><ul><li>Automotive Technology</li><li>Electrical Installation</li><li>Welding and Fabrication</li><li>Computing and IT Support</li></ul><p>Full scholarship covers tuition, materials, and certification fees. Apply through the school guidance office.</p>',
                'status' => 'draft',
                'published_at' => null,
                'author_id' => $operator->id,
            ],
            [
                'title' => 'Creative Arts Scholarship - Call for Entries',
                'category' => 'scholarship',
                'excerpt' => 'New scholarship supporting students in creative arts and design fields.',
                'content' => '<p>The Alumni Creative Arts Scholarship supports talented students in visual arts, music, theater, and design. This scholarship provides both financial support and mentorship from established alumni artists.</p><p>Scholarship includes:</p><ul><li>Tuition support: Rp 20,000,000 per year</li><li>Studio access and materials budget</li><li>Mentorship from alumni professionals</li><li>Exhibition and performance opportunities</li></ul><p>Submit your portfolio and artist statement by August 15, 2026.</p>',
                'status' => 'archived',
                'published_at' => now()->subDays(40),
                'author_id' => $admin->id,
            ],
        ];

        foreach ($articles as $article) {
            News::create([
                'title' => $article['title'],
                'slug' => News::generateSlug($article['title']),
                'category' => $article['category'],
                'excerpt' => $article['excerpt'],
                'content' => $article['content'],
                'author_id' => $article['author_id'],
                'status' => $article['status'],
                'published_at' => $article['published_at'],
            ]);
        }
    }
}
