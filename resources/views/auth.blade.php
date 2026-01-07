<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JobTrackr Auth</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- React CDN -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
</head>

<body class="bg-gradient-to-r from-indigo-600 to-purple-600 min-h-screen flex items-center justify-center">

<div id="root"></div>

<script type="text/babel">
function AuthCard() {
    const [isLogin, setIsLogin] = React.useState(true);

    const toggle = () => setIsLogin(!isLogin);

    const login = async (e) => {
        e.preventDefault();

        const res = await fetch('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: e.target.email.value,
                password: e.target.password.value
            })
        });

        const data = await res.json();

        if (res.ok) {
            localStorage.setItem('token', data.token);
            window.location.href = '/profile';
        } else {
            alert(data.message);
        }
    };

    const register = async (e) => {
        e.preventDefault();

        const res = await fetch('/api/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                name: e.target.name.value,
                email: e.target.email.value,
                password: e.target.password.value,
                password_confirmation: e.target.password_confirmation.value
            })
        });

        const data = await res.json();

        if (res.ok) {
            localStorage.setItem('token', data.token);
            alert('Register success!');
            setIsLogin(true);
        } else {
            alert(JSON.stringify(data.errors));
        }
    };

    return (
        <div className="bg-white w-[800px] h-[450px] rounded-2xl shadow-2xl flex">

            {/* LEFT SIDE (logo stays visible) */}
            <div className="w-1/2 bg-indigo-700 text-white flex flex-col items-center justify-center p-8 relative z-30 select-none">
                <div className="absolute top-6 left-6 bg-white text-indigo-700 rounded-full w-14 h-14 flex items-center justify-center font-extrabold shadow-md">
                    JT
                </div>
                <h1 className="text-4xl font-bold">JobTrackr</h1>
                <p className="mt-4 text-sm opacity-80 text-center">
                    Track your job applications.<br />
                    Stay organized. Get hired.
                </p>
            </div>

            {/* RIGHT SIDE */}
            <div className="w-1/2 p-8 relative overflow-hidden">
                {/* decorative animated accent (moves slightly on toggle) */}
                <div className={`absolute -top-10 -right-10 w-40 h-40 rounded-full bg-gradient-to-br from-indigo-200 to-purple-300 opacity-30 transform transition-all duration-700 ease-out ${isLogin ? 'translate-x-0' : 'translate-x-6'}`}></div>

                {/* LOGIN */}
                <div className={`absolute inset-0 flex items-center justify-center p-6 transform transition-all duration-500 ease-out ${isLogin ? 'translate-x-0 opacity-100 scale-100 z-20' : 'translate-x-6 opacity-0 scale-95 pointer-events-none z-10'}`}>
                    <form onSubmit={login} className="w-full max-w-sm">
                        <h2 className="text-2xl font-bold mb-6">Login</h2>

                        <input name="email" placeholder="Email"
                            className="w-full border p-2 mb-4 rounded" />

                        <input name="password" type="password" placeholder="Password"
                            className="w-full border p-2 mb-4 rounded" />

                        <button className="w-full bg-indigo-600 text-white py-2 rounded">
                            Login
                        </button>

                        <p className="text-sm mt-4 text-center">
                            No account?
                            <span onClick={toggle} className="text-indigo-600 cursor-pointer ml-1 font-semibold">
                                Sign up
                            </span>
                        </p>
                    </form>
                </div>

                {/* REGISTER */}
                <div className={`absolute inset-0 flex items-center justify-center p-6 transform transition-all duration-500 ease-out ${isLogin ? 'translate-x-6 opacity-0 scale-95 pointer-events-none z-10' : 'translate-x-0 opacity-100 scale-100 z-20'}`}>
                    <form onSubmit={register} className="w-full max-w-sm">
                        <h2 className="text-2xl font-bold mb-6">Register</h2>

                        <input name="name" placeholder="Name"
                            className="w-full border p-2 mb-3 rounded" />

                        <input name="email" placeholder="Email"
                            className="w-full border p-2 mb-3 rounded" />

                        <input name="password" type="password" placeholder="Password"
                            className="w-full border p-2 mb-3 rounded" />

                        <input name="password_confirmation" type="password" placeholder="Confirm Password"
                            className="w-full border p-2 mb-4 rounded" />

                        <button className="w-full bg-indigo-600 text-white py-2 rounded">
                            Register
                        </button>

                        <p className="text-sm mt-4 text-center">
                            Already have an account?
                            <span onClick={toggle} className="text-indigo-600 cursor-pointer ml-1 font-semibold">
                                Login
                            </span>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    );
}

ReactDOM.createRoot(document.getElementById('root')).render(<AuthCard />);
</script>

</body>
</html>
