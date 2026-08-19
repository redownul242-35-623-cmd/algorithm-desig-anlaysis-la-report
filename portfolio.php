
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Md. Redownul Islam </title>


    <style>
     

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a, #111827, #1e1b4b);
            color: white;
        }

        /* HEADER */

        header {
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            background: rgba(15, 23, 42, .9);
            backdrop-filter: blur(10px);
            margin-top: 10px;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 10%;
            text-transform: uppercase;
        
        }



        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: white;
            transition: .3s;
        }

        nav ul li a:hover {
            color: #06b6d4;
        }

        /* HERO */

        .hero {
            /* min-height: 100vh; */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 120px 10%;
        }

        .hero-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 180px;
            flex-wrap: wrap;
        }

        .profile-frame {
            width: 320px;
            height: 320px;
            border-radius: 50%;
            padding: 8px;
            background: linear-gradient(45deg,
                    #06b6d4,
                    #8b5cf6,
                    #ec4899,
                    #06b6d4);
            /* animation:spin 8s linear infinite; */
        }

        .profile-frame img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid #0f172a;
        }


        .hero-content {
            flex: 1;
        }

        .hero-content h1 {
            font-size: 60px;
            line-height: 1.2;
            background: linear-gradient(90deg, #06b6d4, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: capitalize;
        }

        .hero-content h2 {
            margin: 20px 0;
            color: #38bdf8;
        }

        .hero-content p {
            color: #cbd5e1;
            line-height: 1.8;
            max-width: 650px;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 30px;
            border-radius: 50px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            background: linear-gradient(90deg, #06b6d4, #8b5cf6);
            transition: .3s;
        }

        .btn:hover {
            transform: translateY(-4px);
        }

        /* SECTION */

        section {
            padding: 90px 10%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            font-size: 40px;
            color: #06b6d4;
        }

        /* CARDS */

        .about,
        .skills,
        .projects {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .card {
            background: rgba(255, 255, 255, .05);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, .1);
            padding: 25px;
            border-radius: 20px;
            transition: .4s;
            margin-bottom: 100px;
            /* margin-left: 200px; */
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 0 25px rgba(139, 92, 246, .4);
        }

        .card h3 {
            margin-bottom: 15px;
            list-style:url("/shared-assets/images/examples/rocket.svg") ;
        }

        /* SKILLS */

        .progress {
            width: 100%;
            height: 12px;
            background: #1e293b;
            border-radius: 30px;
            overflow: hidden;
            margin-top: 10px;
        }

        .progress span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, #06b6d4, #8b5cf6);
        }

        /* CONTACT */

        .contact form {
            max-width: 700px;
            margin: auto;
        }

        .contact input,
        .contact textarea {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            border: none;
            border-radius: 10px;
            background: #111827;
            color: white;
        }

        .contact button {
            padding: 14px 25px;
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            background: linear-gradient(90deg, #06b6d4, #8b5cf6);
        }

        .success {
            text-align: center;
            color: #22c55e;
            margin-bottom: 20px;
        }

        /* FOOTER */

        footer {
            background: #020617;
            text-align: center;
            padding: 20px;
        }

        .social {
            margin-top: 20px;
            text-align: center;
        }

        .social a {
            text-decoration: none;
            color: #06b6d4;
            font-size: 20px;
            margin: 0 10px;
        }

        /* MOBILE */

        @media(max-width:768px) {

            .hero-container {
                flex-direction: column;
                text-align: center;
            }

            .hero-content h1 {
                font-size: 42px;
            }

            .profile-frame {
                width: 250px;
                height: 250px;
            }
        }


           h3{
            text-transform: uppercase;
            background: rgb(83, 61, 184);
            padding: 5px;
            border-radius: 2px;
            transition: .4s;
            margin-bottom: 100px; 
            width: fit-content;
        
            }
    </style>
</head>

<body>

    <header>
        <nav>
            <div class="logo"> <img src="logo.png" alt="" style="height: 50px;">
        
        
        </div>

            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero" id="home">

        <div class="hero-container">

            <div class="profile-frame">
                <img src="akash.jpg" alt="Md Redownul Islam">
            </div>

            <div class="hero-content">

                <h1>MD.redownul islam</h1>

                <h2 id="typing"></h2>

                <p>
                    A motivated Software Engineering student at Daffodil International University with hands-on experience in PHP, MySQL, HTML, CSS, JavaScript, C, Java, and Python. Passionate about developing secure, user-friendly, and responsive web applications. Experienced in database design, CRUD operations, authentication systems, and academic software projects. A quick learner with strong analytical, problem-solving, and teamwork skills, committed to continuous learning and delivering high-quality solutions.
                </p>

                <a href="#contact" class="btn">Hire Me</a>

            </div>

        </div>

    </section>

    <section id="about">

        <h2 class="section-title">About Me</h2>

        <div class="about">

            <div class="card">
                <h3>Education</h3>
                <p>B.Sc. in Software Engineering<br>Daffodil International University</p>
                <BR>
                <p>HSC. in Science <br>Ahammad Uddin Shah Shishu Niketan School and College</p>
            </div>
             
            <div class="card">
                <h3>Experience</h3>
                <p>Web Development, Full-Stack Applications, UI/UX Design and Software Engineering.</p>
            </div>

            <div class="card">
                <h3>Career Goal</h3>
                <p>“I want to be an AI Engineer and develop Smart Systems to solve real life problems using Artificial Intelligence, Machine Learning and Deep Learning Technologies”.</p>
            </div>

        </div>

    </section>

    <section id="skills">

        <h2 class="section-title">Skills</h2>

        <div class="skills">

            <div class="card">
                <h3>HTML</h3>
                <div class="progress"><span style="width:95%"></span></div>
            </div>

            <div class="card">
                <h3>CSS</h3>
                <div class="progress"><span style="width:90%"></span></div>
            </div>

            <div class="card">
                <h3>JavaScript</h3>
                <div class="progress"><span style="width:85%"></span></div>
            </div>

            <div class="card">
                <h3>PHP</h3>
                <div class="progress"><span style="width:80%"></span></div>
            </div>

            <div class="card">
                <h3>MySQL</h3>
                <div class="progress"><span style="width:85%"></span></div>
            </div>

            <div class="card">
                <h3>PYTHON</h3>
                <div class="progress"><span style="width:55%"></span></div>
            </div>



            <div class="card">
                <h3>C</h3>
                <div class="progress"><span style="width:85%"></span></div>
            </div>



    </section>

    <section id="projects">

        <h2 class="section-title">Projects</h2>

        <div class="projects">

            <div class="card">
                <h3>Banking Management System</h3>
                <p>C Language Based Banking Application.</p>
            </div>

            <div class="card">
                <h3>RAW PHP AND DATA MANAGEMENT</h3>
                <li>User login & Registration System.</li>
                <li>Student Management System.</li>
                <li>Result Management System.</li> 
                
            </div>

            <div class="card">
               
                <p></p>
            </div>

        </div>

    </section>

    <section class="contact" id="contact">

        <h2 class="section-title">Contact Me</h2>

        

        <form method="POST">

            <input type="text" name="name" placeholder="Your Name" required>

            <input type="email" name="email" placeholder="Your Email" required>

            <textarea name="message" rows="5" placeholder="Your Message" required></textarea>

            <button type="submit">Send Message</button>

        </form>

    </section>

    <footer>

        <p>© 2026 Md. Redownul Islam | All Rights Reserved</p>

        <div class="social">
            <a href="#">GitHub</a>
            <a href="https://www.linkedin.com/in/md-redownul-islam">LinkedIn</a>
            <a href="https://www.facebook.com/ar.akash.357284">Facebook</a>
        </div>

    </footer>

     <script>
        const texts = [
            "Full-Stack Developer",
            "Software Engineer",
            "Freelancer"
      
        ];

        let count = 0;
        let index = 0;
        let currentText = "";
        let letter = "";

        (function type() {

            if (count === texts.length) {
                count = 0;
            }

            currentText = texts[count];
            letter = currentText.slice(0, ++index);

            document.getElementById("typing").textContent = letter;

            if (letter.length === currentText.length) {

                setTimeout(() => {
                    index = 0;
                    count++;
                    type();
                }, 1500);

            } else {
                setTimeout(type, 100);
            }

        })();
    </script> 

</body>

</html>