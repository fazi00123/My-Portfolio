import convinceMe from "./assets/images/convince me.png";
import lawyer from "./assets/images/lawyer.png";
import luckyMedia from "./assets/images/lucky media.png";
import ollu from "./assets/images/ollu.png";
import treeConnect from "./assets/images/tree connect.png";

const logotext = "FIAZ";
const meta = {
    title: "Muhammad Fiaz Iqbal",
    description: "I’m Muhammad Fiaz Iqbal, a Web Developer and Full Stack Developer.",
};

const introdata = {
    title: "I’m Muhammad Fiaz Iqbal",
    animated: {
        first: "I am a Web Developer",
        second: "I build amazing websites",
        third: "I create frontend interfaces",
    },
    description: "I am a passionate Web Developer with expertise in Frontend and Full Stack Development. I specialize in creating responsive, user-friendly, and modern web applications.",
    your_img_url: "",
};

const dataabout = {
    title: "A bit about myself",
    aboutme: "I am Muhammad Fiaz Iqbal, a dedicated Web Developer with a strong focus on Frontend and Full Stack technologies. I love transforming ideas into reality using code. I have experience working with modern JavaScript libraries, TailwindCSS for responsive styling, and CMS platforms like WordPress to deliver high-quality digital solutions.",
};
const worktimeline = [{
    jobtitle: "Full-Stack Developer",
    where: "RISS",
    date: "2023 - Present",
},
{
    jobtitle: "Frontend Developer",
    where: "RISS",
    date: "2023 - Present",
},
{
    jobtitle: "WordPress Developer",
    where: "RISS",
    date: "2024 - Present",
},
];

const skills = [{
    name: "Frontend",
    value: 100,
},
{
    name: "Tailwindcss",
    value: 100,
},
{
    name: "CMS",
    value: 80,
},
{
    name: "WordPress",
    value: 90,
},
{
    name: "Full stack",
    value: 75,
},
{
    name: "Javascript",
    value: 60,
},
];

const services = [{
    title: "Web Development",
    description: "Building responsive, robust, and fast web applications using modern technologies.",
},
{
    title: "Frontend Design",
    description: "Creating intuitive and interactive user interfaces focusing on user experience.",
},
{
    title: "WordPress & CMS",
    description: "Designing and customizing websites using WordPress and various CMS platforms.",
},
];

const dataportfolio = [{
    img: "https://picsum.photos/400/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/800/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/600/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/300/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/700/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},

{
    img: "https://picsum.photos/400/600/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/300/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/550/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
{
    img: "https://picsum.photos/400/700/?grayscale",
    description: "The wisdom of life consists in the elimination of non-essentials.",
    link: "#",
},
];

const contactConfig = {
    YOUR_EMAIL: "muhammadfiaz1329@gmail.com",
    YOUR_FONE: "+92 3474713319",
    description: "Feel free to reach out to me for any web development projects, collaborations, or inquiries. I am always open to discussing new ideas and bringing them to life.",
    MAIL_API_URL: typeof window !== "undefined" && window.location.hostname === "localhost" && window.location.port === "3000"
        ? "http://localhost/My%20web%20Portfolio/public/send_mail.php"
        : "./send_mail.php",
};

const socialprofils = {
    github: "https://github.com/fazi00123",
    linkedin: "https://www.linkedin.com/in/muhammad-fiaz-iqbal-b37b2233a/",
    twitter: "#",
};
export {
    meta,
    dataabout,
    dataportfolio,
    worktimeline,
    skills,
    services,
    introdata,
    contactConfig,
    socialprofils,
    logotext,
};