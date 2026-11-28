<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PegawaiKaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $departemenMap = [
            'IBS' => ['IBS', 'IBS'],
            'VK' => ['VK', 'VK'],
            'PINANG' => ['PNG', 'PINANG'],
            'PERINATOLOGI' => ['PERI', 'PERINATOLOGI'],
            'CEMARA' => ['CMR', 'CEMARA'],
            'HD' => ['HD', 'HD'],
            'IGD' => ['IGD', 'instalasi gawat darurat'],
            'KOMITE MEDIK' => ['KMD', 'KOMITE MEDIK'],
            'Inst Rawat Jalan' => ['RJ', 'RAWAT JALAN'],
            'IRJA' => ['RJ', 'RAWAT JALAN'],
            'IRNA' => ['RNAP', 'Rawat Inap'],
            'ICU' => ['ICU', 'ICU'],
            'ICCU' => ['ICCU', 'ICCU'],
            'RR' => ['RR', 'RR'],
            'PALEM' => ['PLM', 'PALEM'],
            'ANGGREK' => ['ANG', 'ANGGREK'],
            'BIDARA' => ['BDR', 'BIDARA'],
            'US' => ['US', 'US'],
            'CSSD' => ['CSSD', 'CSSD'],
            'ASOKA' => ['ASK', 'ASOKA'],
            'PINUS' => ['PNS', 'PINUS'],
            'WIJAYA KUSUMA' => ['WK', 'WIJAYA KUSUMA'],
            'INST GIZI' => ['GIZI', 'INST GIZI'],
            'Inst Laboratorium' => ['LAB', 'Inst Laboratorium'],
            'INST LINEN' => ['LIN', 'INST LINEN'],
            'INST SANITASI' => ['SAN', 'INST SANITASI'],
            'IPS' => ['IPS', 'IPS'],
            'INST JENAZAH' => ['JNZ', 'INST JENAZAH'],
            'VERIFIKASI' => ['VER', 'VERIFIKASI'],
            'DRIVER' => ['DRV', 'DRIVER'],
            'SECURITY' => ['SEC', 'SECURITY'],
            'INSTALASI IT' => ['IT', 'Bagian IT/Programer/EDP'],
            'Inst Rekam Medis' => ['RM', 'Inst Rekam Medis'],
            'PPI' => ['PPI', 'PPI'],
            'Inst Farmasi' => ['FRM', 'Inst Farmasi'],
            'KASIR' => ['KSR', 'KASIR'],
            'Direktur' => ['DIR', 'DIREKSI'],
            'Tata Usaha' => ['TU', 'Tata Usaha'],
            'Bidang Pelayanan' => ['YAN', 'Bidang Pelayanan'],
            'Kepegawaian' => ['PEG', 'Kepegawaian'],
            'Penunjang' => ['PNM', 'PENUNJANG MEDIS'],
            'Keuangan' => ['KEU', 'Keuangan'],
            'ISO' => ['ISO', 'ISO'],
            'DIKLAT' => ['DIK', 'DIKLAT'],
            'HUMAS' => ['HMS', 'HUMAS'],
        ];

        foreach ($departemenMap as [$depId, $depNama]) {
            DB::table('departemen')->updateOrInsert(
                ['dep_id' => $depId],
                ['nama' => Str::limit($depNama, 25, '')]
            );
        }

        $rawCsv = <<<'CSV'
1,"Eko Santosa,S.Kep.Ns",IBS
2,"Sugeng Harianto, S.ST.",IBS
3,"Neli Puji Astuti, A.Md.Kep.,",IBS
4,"Supriyanto,S.Kep.Ns.",IBS
5,"Hardian Probo Kirwanto, A.Md.Kep.",IBS
6,"Agung Noorliza S, A.Md.Kep",IBS
7,"Harris Fajar Rahadianto, AMd.Kep.",IBS
8,"Indah Susiloningsih, A.Md.Kep.",IBS
9,"Hari Agung Setiawan, AMd.Kep.",IBS
10,"Safruddin Nur Sasongko, A.Md.Kep",IBS
11,"Aditya Anggar Kusuma, A.Md.Kep",IBS
12,Mei Nurvianda,IBS
13,Bayu Aditya,IBS
14,"Hariyadi Purwo Sunarso,S.Kep.,Ns",IBS
15,"Adecristy Sanjaya,A.Md.Kep",IBS
16,Hengki,IBS
17,"Dwi Umiyati, S.ST.",VK
18,"Titik Dwi Wahyuningsih, A.Md.Keb.",VK
19,"Eris Sunarti, A.Md.Keb.",VK
20,"Siti Aspiyah, A.Md.Keb.",VK
21,"Erma Risdiani, A.Md.Keb.",VK
22,"Siti Rukana, A.Md.Keb",VK
23,"Wiji Rahayu, A.Md.Keb.",VK
24,"Bernadeta Yeni Widya Dianti, A.Md.Keb.",VK
25,"Dita Dwi Saraswati, A.Md.Keb",VK
26,"Ulfa Karisma Yulianti, A.Md.Keb",VK
27,"Sekar Qodarwati,A.Md.Keb",VK
28,"Luvita Anggreini, A.Md.Keb",VK
29,"Windri Nindiastuti, A.Md.Keb.",VK
30,"Deny Asmorowati, A.Md.Keb",VK
31,"Kristin Triwahyuni, A.Md.Keb",VK
32,"Erwin Setyowati, A.Md.Keb",VK
33,"Yuni Purnamasari, A.Md.Keb.",VK
34,"Sylvia Trisnawati,SST",PINANG
35,"Kusmiyati, AMd.Keb.",PINANG
36,"Rika Dwi Cahyanti, A.Md.Keb.",PINANG
37,"Rais Nafriah,A.Md.Keb",PINANG
38,"Indah Puji Rahayu, A.Md.Keb",PINANG
39,"Diana Prabawati, A.Md.Keb",PINANG
40,"Rita Puspita Sari, A.Md.Keb",PINANG
41,"Herwim Cahya Rinawati, A.Md.Keb.",PINANG
42,"Ruda Ayu Novritawati, A.Md.Keb",PINANG
43,"Regita Kusuma Ayuningtyas, A.Md.Keb ",PINANG
44,"Yunita Ria Punarni, A.Md.Keb",PINANG
45,"Nurul Mufidah,A.Md.Keb",PINANG
46,"Amirotun, S.Kep.Ns",PERINATOLOGI
47,"Indhah Fitrianingsih, S.ST",PERINATOLOGI
48,"Siti Wulandari, AMd.Kep.",PERINATOLOGI
49,"Wiwik Prasetyaning Utami, A.Md.Kep",PERINATOLOGI
50,"Sri Hariyati, AMd.Kep.",PERINATOLOGI
51,"Helda Ristyanova, A.Md.Kep",PERINATOLOGI
52,"Wiwik Margianti, A.Md.Kep",PERINATOLOGI
53,"Riza Lolita Putri Utami, A.Md.Kep",PERINATOLOGI
54,"Hilda Aisyafuri, A.Md.Kep",PERINATOLOGI
55,"Artanti Puspita Nastari, A.Md.Kep",PERINATOLOGI
56,"Neva Wilis Mayrismilda, A.Md.Kep   ",PERINATOLOGI
57,"Niken Christiana, S.Kep.Ns",CEMARA
58,"Reni Puji Astuti, S.Kep.Ns",CEMARA
59,"Riyadhotul Aulin Naslak, S.Kep.Ns",CEMARA
60,"Adelia Destarini, A.Md.Kep.",CEMARA
61,"Nanang Tri Prayono, AMd.Kep.",CEMARA
62,"Rizky Widya Kurnian, S.Kep.Ns",CEMARA
63,"Lintang Mega Puspita, A.Md.Kep",CEMARA
64,"Puput Retnowati, A.Md.Kep",CEMARA
65,Dwi Retno Widyawati,CEMARA
66,"Lilik Yuniyati, A.Md.Kep",CEMARA
67,"Yufi Penatara Heni, AMd.Kep.",CEMARA
68,"Ariesta Dyan Suryanti, S.Kep.Ns",CEMARA
69,"Idda Setyaningsih,A.Md.Kep",CEMARA
70,"Novi Damayanti, A.Md.Kep",CEMARA
71,"Sukarno, S.Kep.Ns",HD
72,"Diah Setyorini, A.Md.Kep.",HD
73,"Ike Mustikaningsih, AMd.Kep",HD
74,"Dita Fatku Riska, A.Md.Kep",HD
75,"Nia Chriestianingrum, A.Md.Kep",HD
76,"Nadia Nuraini, S.Kep.Ns",HD
77,"Thurfah Kustiati Azmi, A.Md.Kep",HD
78,"Ernik Wahyuningsih, S.Kep.Ns",HD
79,"Anas Fatoni, A.Md.Kep.",HD
80,"Siti Nurjanah, AMd.Kep.",HD
,Dheani Wuri Mandasari,HD
,"Anita Sulistianingsih, S.Kep.Ns",HD
,"Haryono,S.Kep.Ns",IGD 
,"Rullis Tyana Dwi Novitasari, S.Kep.Ns",IGD
,"Aris Makfiroh, AMd.Kep.",IGD
81,"Ida Sri Rahayuningsih, AMd.Kep.",IGD
82,"Nita Yuliatin, S.Kep.Ns",IGD
83,"Puguh Gunarso, S.Kep.Ns",IGD
84,"Filia Primastyo, S.Kep.Ns",IGD
85,"Novi Puspita Hapsari, A.Md.Kep.",IGD
86,"Azif Mu'arif Zulfandi, A.Md.Kep",IGD
87,"Dewi Suryaningsih, A.Md.Kep",IGD
88,"Afery Nur Setyaningwati, A.Md.Kep",IGD
89,"Dani Nuraini Sholikhatin, A.Md.Kep",IGD
,"Suwoto, S.Kep.Ns",IGD
,"Mayang Kusumayani, S.Kep.Ns",IGD
90,"Lintang Sidiq Sampurno, S.Kep.Ns",IGD
91,"Alfatih Allan Bantara, A.Md.Kep",IGD
92,"Ari Dwi Wahyuni, A.Md.Kep",IGD
93,"Sabila A'cla Fahrodin, A.Md.Kep",IGD
93b,"Sectio Angga Ersanto, A.Md.Kep.",IGD
94,Ayu ,IGD
95,"Eka Budi Kusuma, S.Kep.Ns",IGD
97,"Okky Cahyo Widodo, S.Kep.Ns",IGD
99,"Lilis Andriani, A.Md.Kep",IGD
100,"Agus Dwi Prasongko, A.Md.Kep",IGD
101,"Irene Indah Lundari, A.Md.Keb.",IGD
102,"dr. Ahmad Ralibi, Sp.B",KOMITE MEDIK
103,"dr. Dwi Wahyuni, Sp.PD",KOMITE MEDIK
104,"dr. A.Rakhman Wijaya, Sp.KFR",KOMITE MEDIK
105,"dr. Sriyono, Sp.U",KOMITE MEDIK
106,"dr. Winangku Isparyanto, M.Kes, Sp.S",KOMITE MEDIK
107,"dr. Rodlijatul Mahfudzoh, Sp.PA",KOMITE MEDIK
108,"dr. Budi Suharto, Sp.OG",KOMITE MEDIK
109,"dr. Indra Dwiyanto Wibowo, Sp.KJ",KOMITE MEDIK
110,"dr Apriska Mega,SpOG",KOMITE MEDIK
111,"dr. Satriyo Setiohadi, Sp.THT-KL",KOMITE MEDIK
112,"drg. Yoanita Dwiadina, Sp.KG",KOMITE MEDIK
113,"dr. Taufiq Hafid Noor Reza,SpKJ",KOMITE MEDIK
114,"dr. Rohmad Hariyono, Sp.An",KOMITE MEDIK
115,"dr. Bambang Kusbandono, Sp.A",KOMITE MEDIK
116,"dr. Pertiwi Rosanti, Sp.PD",KOMITE MEDIK
117,"dr. Galuh Dyah Puspitasari,SpDVE",KOMITE MEDIK
118,"dr. Aries Krisbiyantoro, Sp.A",KOMITE MEDIK
119,"dr. Anik Mulyaningsih, Sp.PD",KOMITE MEDIK
120,"dr. Krisna Indrawanto, Sp.P",KOMITE MEDIK
121,"dr. Wisnu Sakulat, Sp.JP",KOMITE MEDIK
122,"dr. Donny Prayono, Sp.B",KOMITE MEDIK
123,"dr. Ayu Puspitasari, Sp.M",KOMITE MEDIK
124,"drg. Agus Suprapto, Sp.Ort",KOMITE MEDIK
125,"dr. Eny Purwoningsih,SpMK",KOMITE MEDIK
126,"dr. I Putu Suharta Putra, Sp.PD",KOMITE MEDIK
127,"dr. Dukut Rahardjo Agung H., Sp.OG",KOMITE MEDIK
128,dr. Haris Kurniawan,KOMITE MEDIK
129,dr. Ayu Miftakhun Nikmah,KOMITE MEDIK
130,dr. Sari Yustikarini,KOMITE MEDIK
131,dr. Noviarina Herawati,KOMITE MEDIK
132,dr. Niken Kusumaningtyas,KOMITE MEDIK
133,dr. Asih kurniasari,KOMITE MEDIK
134,dr. Sita Aulia Sari,KOMITE MEDIK
135,dr. Wijayanti Diyah Ayuningsih,KOMITE MEDIK
136,dr. Mokhammad Faisol Abdullah,KOMITE MEDIK
137,"Linda Kusuma Wardani, SH",KOMITE MEDIK
138,"Katwadi,S.Kep.Ns",Inst Rawat Jalan
139,"Istoyo, S.Kep.Ns",Inst Rawat Jalan
140,"Sunarto,S.Kep.Ns",Inst Rawat Jalan
140b,"Mustofa, S.Kep.Ns",Inst Rawat Jalan
141,"Endah Hestiningtyas, S.Kep.Ns",Inst Rawat Jalan
142,"Sumarsih, S.Kep.Ns",Inst Rawat Jalan
143,"Erlita Ulfa Hamanda Putri, A.Md.Kep",Inst Rawat Jalan
144,"Karmiati, S.Kep.Ns",Inst Rawat Jalan
145,"Gunardi, AMd.Kep.",Inst Rawat Jalan
146,"Tri Sumantoro, AMd.Kep.",Inst Rawat Jalan
147,"Wiwik Pujiastutik, S.Kep.Ns",Inst Rawat Jalan
148,"Zuli Dwi Ernawati, S.ST.",Inst Rawat Jalan
149,"Wuri Wisma Ardiyani, A.Md.Kep.",Inst Rawat Jalan
150,"Dian Juni Wisanki, AMd.Kep.",Inst Rawat Jalan
151,"Yoyon Arifin, AMd.Kep.",Inst Rawat Jalan
152,"Sri Widiastuti, A.Md.Keb.",Inst Rawat Jalan
153,"Tutus Runika Wuri, A.Md. Kg",Inst Rawat Jalan
154,"Erma Budi Susilowati, S.Kep.Ns",Inst Rawat Jalan
155,"Utami Kustianingrum, S.ST",Inst Rawat Jalan
156,"Mohamad Fatoni, A.Md.Kg",Inst Rawat Jalan
157,"Erlangga Andi Mustofa, A.Md.Kep",Inst Rawat Jalan
158,"Wiwik Purwati, A.Md.Keb.",Inst Rawat Jalan
159,"Kasdianto,S.Kep.Ns.",Inst Rawat Jalan
160,"Etik Ratnawati, A.Md.Kep.",Inst Rawat Jalan
161,"Yulip Lestari, S.Kep.Ns",Inst Rawat Jalan
162,"Andina Pramesti, A.Md.F",Inst Rawat Jalan
163,"Nurul Khanifah, A.Md",Inst Rawat Jalan
164,"Margi Rizki Bahagia, A.Md",Inst Rawat Jalan
166,"Ruliana Yuni Ekawati, S.Kep.Ns",ICU
167,"Dwi Andriani, S.Kep.Ns",ICU
168,"Kusuma Fatmayanti, A.Md.Kep.",ICU
169,"Puput Eka Yuwaningtyas, A.Md.Kep.",ICU
170,"Kadek Rahayu Liani, A.Md.Kep",ICU
171,"Agustina Kusdyawati, S.Kep.Ns",ICU
172,"Dwi Rekno Indarwaty, A.Md.Kep",ICU
173,"Maulana Noviyanto, S.Kep.Ns",ICU
174,"Eka Arintha Saputri, A.Md.Kep",ICU
175,"Aries Sundoro, S.Kep.Ns",ICU
176,"Anik Purwanti, A.Md.Kep",ICU
177,"Esti Nur Fitriana, A.Md.Kep ",ICU
178,"Wiwin Setiyo Rini, S.Kep.Ns",ICU
179,"Ginanjar Agung Saputra, S.Kep.Ns",ICU
180,"Saptian Deny Priadi, A.Md.Kep",ICU
181,"Ninik Pujayanti, S.Kep.Ns",ICCU
182,"Slamet Riyadi, AMd.Kep.",ICCU
183,"Wiwin Rahayuning Utami, S.Kep.Ns",ICCU
184,"Iin Krisnawati, AMd.Kep.",ICCU
185,"Aning Puspita Sari, A.Md.Kep.",ICCU
186,"Sri Murtini, A.Md.Kep.",ICCU
187,"Dina Sukmawati, A.Md.Kep.",ICCU
188,"Suprapto, A.Md.Kep",ICCU
189,"Saptian Deny Priadi, A.Md.Kep",ICCU
190,"Margareta Erlina W, S.Kep.Ns",ICCU
191,"Erma Widhayanti,A.Md.Kep",ICCU
192,"Sunarto, S.ST",RR
193,"Anton Wahyu H, A.Md.Kep",RR
194,"Prasetyo Abdi Wibowo, A.Md.Kep",RR
195,"Etik Tri Kurniawati, A.Md.Kep",RR
196,"Sukma Andy Asmara, A.Md.Kep",RR
197,"Tri Hadi Nurwahyudi, A.Md.Kep",RR
198,"Hestina Nilasari, A.Md.Keb",RR
199,"Atin Hartoko Setyawan, AMd.Kep.",RR
,"Edi Santoso, A.Md.Kep.",RR
200,"Bagyo Setyawan, S.Kep.Ns",PALEM
201,"Hartini, AMd.Kep.",PALEM
202,"Fitri Wulandari, A.Md.Kep.",PALEM
203,"Rofika Desiana, A.Md.Kep",PALEM
204,"Jadmika Hariwibowo, A.Md.Kep",PALEM
205,"Inna Sulistiyani, S.Kep.Ns",PALEM
206,"Putri Ayu Istiqomah, S.Kep.Ns",PALEM
207,"Yossy Dwi Mukaromah, A.Md.Kep",PALEM
208,"Ayu Nurlaily Octavia, A.Md.Kep",PALEM
209,"Wahyu Indriana, A.Md.Kep",PALEM
210,"Karfian Dwi Krisdianti, A.Md.Kep",PALEM
211,"Devi Fatma Uriyanti, A.Md.Kep",PALEM
212,"Bayu Adityo Nugroho, A.Md.Kep",PALEM
,"Sriyati, A.Md.Kep",PALEM
,"Rury Sofia R,A.Md.Kep",PALEM
213,"Katwadi,S.Kep.Ns",ANGGREK
214,"Ila Nurhamimah, A.Md.Kep",ANGGREK
215,"Suhartini, S.Kep.Ns",ANGGREK
216,"Sri Mei Puji., S.Kep.,Ns",ANGGREK
217,"Setya Indriani, A.Md.Kep",ANGGREK
218,"Siti Ambar Sari, A.Md.Kep",ANGGREK
219,"Puspitasari, A.Md.Kep",ANGGREK
220,"Erna Kurniawati, A.Md.Kep",ANGGREK
221,"Desi Purwantini, S.Kep.Ns",ANGGREK
,"Ayu Dhiyah Puspita Sari, A.Md.Kep",ANGGREK
,"Kristanti Aprilia Sari, A.Md.Kep     ",ANGGREK
,Lia,ANGGREK
222,"Yulianti, AMd.Kep.",BIDARA
223,"Wiwing Winarto, A.Md.Kep",BIDARA
224,"Elyas Nurbaini, A.Md.Kep",BIDARA
225,"Rondie Tandang Setyoko, A.Md.Kep",BIDARA
226,"Dhendy Ardhian Christy, A.Md.Kep",BIDARA
227,Riko Artantya Vidyartha A.Md.Kep,BIDARA
228,"Arisha Putri Prasanty, A.Md.Kep",BIDARA
229,"Diana Hajar Fadhila, A.Md.Kep",BIDARA
230,"Mery Arnita Wulansari, A.Md.Kep",BIDARA
231,"Iga Dyah Ratna Sari, S.Kep.Ns",BIDARA
232,"Erlita Ulfa Hamanda Putri, A.Md.Kep",BIDARA
233,"Ida Sri Wahyuni, AMd.Kep.",US
234,"Yenta Ardiyanti S, A.Md.Kep.",US
235,"Ferry Novianto, A.Md.Kep",US
236,"Novita Indri Astuti, A.Md.Kep",US
237,"Joko Santoso, A.Md.Kep",US
238,"Sunarti, S.Kep.Ns",US
239,"Harnik Kopita Sari, A.Md.Kep",US
240,"Wahyu Ika Windiyaningrum, S.Kep.Ns",US
241,"Rosita Anggraini, A.Md.Kep",US
,"Elvira Rosa Rachmawati, A.Md.Kep",US
,"Ratih Rachmawati,A.Md.Kep",US
242,"Retno Setiyowati, A.Md",CSSD
243,Sukeni,CSSD
244,Muryadi,CSSD
245,"Yanuar Ihsan, S.Kom",CSSD
246,Sucahyono,CSSD
247,Alaska Prisma Yoga Pratama,CSSD
248,Syahrir Ibnu Qhoiril,CSSD
249,"Daryati, Amd.Kep.",ASOKA
250,"Dwi Prasetyo Kristiningrum, AMd.Kep.",ASOKA
251,"Lasmini, Amd.Kep",ASOKA
252,"Hestinia Widya Wardani, A.Md.Kep",ASOKA
253,"Ismiatun, AMd.Kep.",ASOKA
254,"Mega Rahmawati, A.Md.Kep",ASOKA
255,"Gusti Aliffian Putra Ramadhan, A.Md.Kep",ASOKA
256,"Toni Makrupin, A.Md.Kep",ASOKA
,"Dwi Yulianti, S.Kep.Ns.",ASOKA
257,"Risma Setya Pratiwi, A.Md.Kep",ASOKA
258,"Rizki Uswatun Kasana, S.Kep.Ners ",ASOKA
,"Yesi Iis Nanuroh, A.Md.Kep",ASOKA
259,"Tejo Pramono, S.Kep.Ns.",PINUS
261,"Ririn Sulistyorini, A.Md.Kep.",PINUS
261b,"Rizky Dinar Putri Cahyanti, A.Md.Kep",PINUS
262,"Tri Mei Lestari, A.Md.Kep",PINUS
263,"Rina Susianawati, S.Kep.Ns",PINUS
265,"Kristanti Aprilia Sari, A.Md.Kep     ",PINUS
266,"Aditya Fendi Kristianto, A.Md.Kep",PINUS
267,"Ika Kusumaningrum, A.Md.Kep",PINUS
268,"Shafikha Maylita Azzura, A.Md.Kep",PINUS
269,"Dianita Nurtama, S.Kep.Ns",PINUS
270,"Rina Susianawati, S.Kep.Ns",PINUS
271,"Niken Christiana, S.Kep.Ns",WIJAYA KUSUMA
272,"Dian Wahyu Wijayanti, S.Kep.Ns",WIJAYA KUSUMA
273,"Eko Purwanto, A.Md.Kep",WIJAYA KUSUMA
274,"Nining Puji Rahayu, A.Md.Kep",WIJAYA KUSUMA
275,"Nani Hartati, S.Kep.Ns",WIJAYA KUSUMA
276,"Pepi Rahayu Indah S, AMd.Kep.",WIJAYA KUSUMA
277,"Rika Oktavianti, A.Md.Kep",WIJAYA KUSUMA
278,"Sulistyorini Budi Wahyuni, A.Md.Kep",WIJAYA KUSUMA
279,"Dian Wahyu Puspitawati, A.Md.kep",WIJAYA KUSUMA
280,Ahmad Aris Tyanto,WIJAYA KUSUMA
281,"Winarti, S.Kep.Ns",WIJAYA KUSUMA
282,"Andriani Astuti, S.Gz",INST GIZI
283,"Harsanti Yundaswari, S.Gz",INST GIZI
284,"Dewi Rima Amanda, S.Gz",INST GIZI
285,"Aries Tika Windawati, A.Md, Gz",INST GIZI
286,"Sri Sulastrianingsih, A.Md.Gz",INST GIZI
287,"Ayu Dinar Lestari, A.Md.Gz",INST GIZI
288,Novitasari,INST GIZI
289,Suyanti,INST GIZI
290,Leny Wijayanti,INST GIZI
291,Suyatmi,INST GIZI
292,Rita Kurniasih,INST GIZI
293,Fifi Trisnawatiningtyas,INST GIZI
294,Wijiati,INST GIZI
295,Purwati,INST GIZI
296,Gunarto,INST GIZI
297,Ishariyanto,INST GIZI
298,Suratmi,INST GIZI
299,Bambang Sujatmiko,INST GIZI
300,Rima Handayani,INST GIZI
301,Naila Zakiyatus Saadah,INST GIZI
302,Diva Octa Scorryla,INST GIZI
303,Sukartini,INST GIZI
304,Bambang Endro Susanto,INST GIZI
,"Masri Ulfah, A.Md.AK",Inst Laboratorium
,"Nur Wahidatun Nafiah, A.Md.AK",Inst Laboratorium
,"Dyah Widiastutik, A.Md.AK",Inst Laboratorium
,"Siti Nur Arini, A.Md.AK.",Inst Laboratorium
,"Dwi Daryanti, A.Md.AK",Inst Laboratorium
309,"Agus Triyastuti, A.Md.AK",Inst Laboratorium
310,"Yohana Krisnatyas Kusuma, A.Md.AK",Inst Laboratorium
311,"Vanda Meilina Ardisty, A.Md.AK",Inst Laboratorium
312,"Christine Destyara Dewi, A.Md.AK",Inst Laboratorium
313,"Andriani Widiastuti, A.Md.AK",Inst Laboratorium
314,"Galih Rismaningtyas, A.Md.AK",Inst Laboratorium
315,"Yuliana Kusuma.W, A.Md.AK",Inst Laboratorium
316,"Anis Latifah, A.Md.AK",Inst Laboratorium
317,"Ayu Dwi Lestari, A.Md.AK",Inst Laboratorium
318,Reza Nur Rachim Husain,Inst Laboratorium
319,"Arda Nadia Kumalasari, ST",Inst Laboratorium
320,Watini,INST LINEN
323,Hartono,INST LINEN
324,Untung,INST LINEN
,N. Lutfi Aqrubi,INST LINEN
,Munir Ghozali,INST LINEN
,Hani Sartono,INST LINEN
325,Ahmad Susanto,INST LINEN
326,"Ronang Supraba, A.Md",INST SANITASI
327,"Rini Sugiono, A.Md",INST SANITASI
328,Qodar Saifudin,INST SANITASI
329,Eko Sunaryo,INST SANITASI
330,Bejo,INST SANITASI
331,Untung,INST SANITASI
332,"Rizsa Hardhian Winata, A.Md",INST SANITASI
333,"Suwaji, SST",IPS
334,"Wawan Yulianto, A.Md.Tek.Med",IPS
335,"Dwi astutik, A.Md.Tek.Med",IPS
336,"M. Saifulloh, A.Md",IPS
337,Waryoto,IPS
338,Wahyu Guretno,IPS
339,Tri Waluyo,IPS
340,"Arief Yudhiarso Legowo, ST",IPS
342,Nani Wijayanto,IPS
379,Parmihanto,INST JENAZAH
380,Edi Susila,INST JENAZAH
381,M. Hariyanto,INST JENAZAH
382,Widarto,INST JENAZAH
383,Rahmat Zainul Anwar,INST JENAZAH
384,Abdul Rochim Nofianto,INST JENAZAH
386,Lina Nurmawanti,VERIFIKASI
387,"Asri Marina Pristiyani, SE",VERIFIKASI
388,"Talita Deby Gisca PP, SE",VERIFIKASI
389,"Satriyo Prabowo, S.Ikom",VERIFIKASI
390,"Dita Sundarningsih, S.Kom",VERIFIKASI
391,"Luluk Eko Darsono, S.Kom",VERIFIKASI
392,"Rahmawati Deny Andrian, S.Kep",VERIFIKASI
393,Arda Rizki Indah Puspitasari,VERIFIKASI
394,Puji Winarko,VERIFIKASI
395,Aditya Indra Febrianto,VERIFIKASI
396,Yudhi Wijaya Ardhianto,VERIFIKASI
397,"Amir Mahmud, ST",VERIFIKASI
398,Richel Kristanto,VERIFIKASI
399,Iwan Budhiarto,DRIVER
400,Gondo Dwi Hastanto,DRIVER
401,Sugianto,DRIVER
402,Endrik Wahyu Yulianto,DRIVER
403,Juwito,DRIVER
404,Eko Romdhoni Hardiyono,DRIVER
405,Sukianto,DRIVER
407,Sunyoto,SECURITY
409,Winarno,SECURITY
410,Mahmud Seno Fitrianto,SECURITY
411,Mulyanto,SECURITY
412,Edi Suwoko,SECURITY
413,David Ferniawan,SECURITY
415,Khoirul Yulidha Putra,SECURITY
416,Topan Eka Cahyanto,SECURITY
417,Jajang Nurahman,SECURITY
418,Isnan Icuk Prasetyo,SECURITY
419,Ferry Handoko,SECURITY
420,Shoiful Arifin,SECURITY
422,"Heri Nur Setiawan, S.Kom",INSTALASI IT
423,Yoga,INSTALASI IT
424,"Ivan Joi Pramana, S.Kom",INSTALASI IT
425,"Adi Rahman Seto, S.Kom",INSTALASI IT
426,"Nurul Latifah, A.md.Kom",INSTALASI IT
427,"Sylvia Eta Fransiska, A.Md.PK",Inst Rekam Medis
428,"Galuh Ambarsari, A.Md",Inst Rekam Medis
429,"Ratna Wulandari, A.Md",Inst Rekam Medis
430,Ciska Yessi Nirmala,Inst Rekam Medis
431,Mari'atul Hasanah,Inst Rekam Medis
432,Reza Geta Pratiwi,Inst Rekam Medis
434,Tamiran,Inst Rekam Medis
435,Aulia Mustika K.A.Md.PK,Inst Rekam Medis
436,Agus Salim,Inst Rekam Medis
437,Haryono,Inst Rekam Medis
438,Trinanda Widya Ayu Larasati,Inst Rekam Medis
439,Sadi Budianto,Inst Rekam Medis
440,Dwi Retno Widyawati,Inst Rekam Medis
441,"Novi Damayanti, A.Md.Kep",Inst Rekam Medis
442,"Yesi Iis Nanuroh, A.Md.Kep",Inst Rekam Medis
443,Karfian Dwi Krisdianti,Inst Rekam Medis
444,Nurul Farida,Inst Rekam Medis
445,Ega Pamilia Putri,Inst Rekam Medis
446,Dwi Teguh Prastyo,Inst Rekam Medis
447,Amirul Hadi Praba Prathama,Inst Rekam Medis
448,Fitria Maulida,Inst Rekam Medis
449,"Hesti Cici Mardiyanti N, A.Md.RMIK",Inst Rekam Medis
450,Sundari,Inst Rekam Medis
451,Rahayu Mahardika,Inst Rekam Medis
452,"Rizky Puspitasari, S.Ikom",Inst Rekam Medis
453,"Danny Putra Setiawan, A.Md.RMIK",Inst Rekam Medis
454,Riafitri Agus Tiani,Inst Rekam Medis
455,"Octavia nurul Anggraini, A.Md.Kes",Inst Rekam Medis
456,Avitnas Rivaldy Santoso,Inst Rekam Medis
457,"Aine Artalia,S.Kep.Ns",PPI
458,"Setya Indriani, A.Md.Kep",PPI
459,"Hestinia Widya Wardani, A.Md.Kep",IRJA
461,"Sri Lestari, S.Farm, Apt",Inst Farmasi
462,"Sri Handayani, A.Md.Farm",Inst Farmasi
463,"Titik Indiyah, A.Md.Farm",Inst Farmasi
464,"Gystalia Jenny Rosmalla S, S.Farm.Apt",Inst Farmasi
465,"Kyesti Al Fithroh, S.Farm.Apt",Inst Farmasi
466,"Dian Yuni Astuti, S.Farm.Apt",Inst Farmasi
467,"Pivin Ermawati, A.Md.Farm",Inst Farmasi
468,"Endang Widiyawati, A.Md.Farm",Inst Farmasi
469,"Yeni Indrawati, A.Md",Inst Farmasi
470,"Yuni Hastutik, A.Md.AF",Inst Farmasi
471,"Lusiana, A.Md.Farm",Inst Farmasi
472,"Kristina Ernawati, A.Md.Farm",Inst Farmasi
473,"Wiwik Suhartini, A.Md.Farm",Inst Farmasi
474,"Dewi Rahmawati, A.Md.Farm",Inst Farmasi
475,Ngaliman,Inst Farmasi
476,Dwi Hartanto,Inst Farmasi
477,"Siti Komariyah, A.Md.Farm",Inst Farmasi
478,"Lina Setyaningtyas, S.Farm.Apt",Inst Farmasi
479,"Taufik Harris, S.Farm.Apt",Inst Farmasi
480,"Yuli Safitri, S.Farm.Apt",Inst Farmasi
481,Erma Rahmawati,Inst Farmasi
482,Karina Yuniar Putri,Inst Farmasi
483,Wigati Andayani,Inst Farmasi
484,Septian Wahyu Dewanti,Inst Farmasi
485,Hermanto,Inst Farmasi
486,Suwandi ,Inst Farmasi
487,Nur Rohman,Inst Farmasi
488,Fitrian Handitta Pramesti,Inst Farmasi
489,Dwi Budi Utami,Inst Farmasi
490,Nur Layla Suroiyah,Inst Farmasi
491,Dicky Hermawan,Inst Farmasi
492,Ngilmi Handayani,Inst Farmasi
493,Andik Setyo Budi,KASIR
494,Agung S Noor Rachmanto,KASIR
495,"Istiana Candra Dewi, A.Md",KASIR
495b,Adib Mashuri,KASIR
496,"Riska Rahmawati, S.Pd",KASIR
496b,Sutiono,KASIR
497,"Arub Mufid, A.Md",KASIR
498,"dr.Selly Fitriani,MM",Direktur
499,"Erna Rochmawati,MM",Tata Usaha
500,Aditya Thamrin Rhomadani,Tata Usaha
501,"Wisnu Wahyu Nugroho, SE",Tata Usaha
502,"Effi Sukesi, A.Md",Tata Usaha
505,Shodiqin,Tata Usaha
506,"Niken Tiya Wahyuni, S.I.Kom",Tata Usaha
508,Dudung Warobu A,Tata Usaha
509,"Suyono,S.Kep.,Ns.,M.Kes",Bidang Pelayanan
510,dr Didik Indrawanto,Bidang Pelayanan
511,Nur Indra Dewi,Bidang Pelayanan
512,"Dian Ariani, SE",Bidang Pelayanan
513,"Nur Salim Mukhlis, SH",Kepegawaian
515,"Nur Widy Cahyani, SKM",Kepegawaian
516,Sigit Purnomo,Kepegawaian
517,"Nur Farida, S.IKom ",Kepegawaian
518,"Wirawan teguh, A.Md",Kepegawaian
519,Ucok Dwi Prabowo,Kepegawaian
520,Sasanti ,Penunjang
521,"Danang Sasongko,S.Kep.Ns",Penunjang
522,"Sulastri, ST",Penunjang
523,Titik Rahayuningsih,Penunjang
524,Supartin,Penunjang
524b,"Arda Nadia Kumalasari, ST",Penunjang
525,"Fadilla Nur Arfiani, S.Farm. Apt",Penunjang
526,"Yenny Indah S, SKM",Keuangan
527,"Agustin Debi Virnawati, SE",Keuangan
528,"Sri Maryani, SE",Keuangan
530,Yuli Endah Yustiana,Keuangan
531,"Indah Puji M, SKM",Keuangan
532,Arpin Karyawati,Keuangan
534,"Didik Setiawan, SE",Keuangan
536,"Linda Fitri Nur Cahyani, S.Pd ",Keuangan
537,Nadia Sinartrya Bharata,Keuangan
538,Anang Prasetyo,ISO
539,"Ila Nurhamimah, A.Md.Kep",ISO
540,Nani Wijayanto,ISO
541,"Danis Dwi A, A.Md.Kep",ISO
542,"Chrisdiana Safitri, A.Md.KL",ISO
543,"Trimo, S.Kep.Ns",DIKLAT
544,"Sari Kurnianingsih, SKM",DIKLAT
545,"Yoyok Andik Setyawan, SKM",HUMAS
546,"Tri Ananda Putra, A.Md",HUMAS
CSV;

        $today = Carbon::now()->format('Y-m-d');
        $existingByName = DB::table('pegawai')
            ->select('nik', 'nama', 'departemen')
            ->get()
            ->keyBy(fn ($row) => mb_strtolower(trim($row->nama)));

        $existingNiks = DB::table('pegawai')->pluck('nik')->flip()->toArray();
        $counter = 1;
        $inserted = 0;
        $updated = 0;

        foreach (preg_split('/\r\n|\r|\n/', trim($rawCsv)) as $line) {
            $cols = str_getcsv($line);
            $nama = trim((string) ($cols[1] ?? ''));
            $ruang = trim((string) ($cols[2] ?? ''));

            if ($nama === '' || $ruang === '' || ! isset($departemenMap[$ruang])) {
                continue;
            }

            $namaClean = Str::limit($nama, 50, '');
            $depId = $departemenMap[$ruang][0];
            $key = mb_strtolower($namaClean);

            if (isset($existingByName[$key])) {
                $existing = $existingByName[$key];
                if ($existing->departemen === '-' || $existing->departemen === '') {
                    DB::table('pegawai')
                        ->where('nik', $existing->nik)
                        ->update(['departemen' => $depId]);
                    $updated++;
                }
                continue;
            }

            do {
                $nik = 'K26-' . str_pad((string) $counter++, 4, '0', STR_PAD_LEFT);
            } while (isset($existingNiks[$nik]));

            $existingNiks[$nik] = true;
            $existingByName[$key] = (object) [
                'nik' => $nik,
                'nama' => $namaClean,
                'departemen' => $depId,
            ];

            DB::table('pegawai')->insert([
                'nik' => $nik,
                'nama' => $namaClean,
                'jk' => 'Pria',
                'jbtn' => '-',
                'jnj_jabatan' => '-',
                'kode_kelompok' => '-',
                'kode_resiko' => '-',
                'kode_emergency' => '-',
                'departemen' => $depId,
                'bidang' => '-',
                'stts_wp' => '-',
                'stts_kerja' => '-',
                'npwp' => '',
                'pendidikan' => '-',
                'gapok' => 0,
                'tmp_lahir' => '',
                'tgl_lahir' => '1990-01-01',
                'alamat' => '',
                'kota' => '',
                'mulai_kerja' => $today,
                'ms_kerja' => '<1',
                'indexins' => '-',
                'bpd' => 'BPD',
                'rekening' => '',
                'stts_aktif' => 'AKTIF',
                'wajibmasuk' => 0,
                'pengurang' => 0,
                'indek' => 0,
                'mulai_kontrak' => $today,
                'cuti_diambil' => 0,
                'dankes' => 0,
                'photo' => '',
                'no_ktp' => '',
            ]);

            $inserted++;
        }

        $this->command?->info("PegawaiKaryawanSeeder selesai: {$inserted} ditambahkan, {$updated} diperbarui departemennya.");
    }
}
