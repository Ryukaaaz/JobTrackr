<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobTrackr - Profile</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- React CDN -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
</head>

<body class="bg-gray-50">

<div id="root"></div>

<script type="text/babel">
function ProfileDashboard() {
    const [user, setUser] = React.useState(null);
    const [jobs, setJobs] = React.useState([]);
    const [loading, setLoading] = React.useState(true);
    const [showForm, setShowForm] = React.useState(false);
    const [formData, setFormData] = React.useState({
        company_name: '',
        position_title: '',
        application_status: 'applied',
    });
    const [submitting, setSubmitting] = React.useState(false);

    const token = localStorage.getItem('token');

    // editing state for inline status edits
    const [editingJobId, setEditingJobId] = React.useState(null);
    const [editingStatus, setEditingStatus] = React.useState('');

    React.useEffect(() => {
        loadProfile();
        loadJobs();
    }, []);

    const loadProfile = async () => {
        try {
            const response = await fetch('/api/user', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            setUser(data);
        } catch (error) {
            console.error('Error loading profile:', error);
            if (error.status === 401) {
                localStorage.removeItem('token');
                window.location.href = '/';
            }
        }
    };

    const loadJobs = async () => {
        try {
            const response = await fetch('/api/jobs', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            setJobs(data);
        } catch (error) {
            console.error('Error loading jobs:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleFormChange = (e) => {
        const { name, value } = e.target;
        setFormData({
            ...formData,
            [name]: value
        });
    };

    const handleAddJob = async (e) => {
        e.preventDefault();
        setSubmitting(true);

        try {
            const response = await fetch('/api/jobs', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            if (response.ok) {
                setFormData({
                    company_name: '',
                    position_title: '',
                    application_status: 'applied',
                });
                setShowForm(false);
                loadJobs();
            } else {
                alert('Error adding job application');
            }
        } catch (error) {
            console.error('Error adding job:', error);
            alert('Error adding job application');
        } finally {
            setSubmitting(false);
        }
    };

    const handleLogout = async () => {
        try {
            await fetch('/api/logout', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
        } catch (error) {
            console.error('Error logging out:', error);
        }
        localStorage.removeItem('token');
        window.location.href = '/';
    };

    const allowedOptions = (current) => {
        if (current === 'applied') return ['applied','interviewing'];
        if (current === 'interviewing') return ['interviewing','offered','accepted','rejected'];
        if (current === 'offered') return ['offered','accepted','rejected'];
            if (current === 'accepted' || current === 'rejected') return [current, 'offered'];
        return [current];
    };

    const startEdit = (job) => {
        setEditingJobId(job.id);
        setEditingStatus(job.application_status);
    };

    const cancelEdit = () => {
        setEditingJobId(null);
        setEditingStatus('');
    };

    const saveEdit = async (jobId) => {
        if (!editingStatus) return;
        try {
            const res = await fetch(`/api/jobs/${jobId}`, {
                method: 'PATCH',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ application_status: editingStatus })
            });
            if (res.ok) {
                cancelEdit();
                loadJobs();
            } else {
                const data = await res.json();
                alert(data.message || 'Failed to update status');
            }
        } catch (err) {
            console.error('Error updating status:', err);
            alert('Error updating status');
        }
    };

    const getStatusColor = (status) => {
        const colors = {
            'applied': 'bg-blue-100 text-blue-800',
            'interviewing': 'bg-yellow-100 text-yellow-800',
            'accepted': 'bg-green-100 text-green-800',
            'rejected': 'bg-red-100 text-red-800'
        };
        return colors[status] || 'bg-gray-100 text-gray-800';
    };

    if (loading) {
        return (
            <div className="flex items-center justify-center min-h-screen bg-gray-50">
                <div className="text-xl text-gray-600">Loading...</div>
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
            {/* Header */}
            <header className="bg-white shadow">
                {/* User Welcome Card */}
                {user && (
                    <div className="bg-white rounded-lg shadow-md p-6 mb-8">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-gray-600 text-sm">Welcome back,</p>
                                <h2 className="text-2xl font-bold text-gray-900">{user.name}</h2>
                                <p className="text-gray-500 mt-1">{user.email}</p>
                            </div>
                            <div className="text-right">
                                <button
                                    onClick={handleLogout}
                                    className="px-6 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition duration-200"
                                >
                                    Logout
                                </button>
                            </div>
                        </div>
                        
                    </div>
                )}
            </header>
            {/* Main Content */}
            <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {/* Add New Job Button */}
                <div className="mb-8">
                    <button
                        onClick={() => setShowForm(!showForm)}
                        className="px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition duration-200 shadow-md"
                    >
                        {showForm ? '✕ Cancel' : '+ Add New Job Application'}
                    </button>
                </div>

                {/* Add Job Form */}
                {showForm && (
                    <div className="bg-white rounded-lg shadow-md p-6 mb-8">
                        <h3 className="text-xl font-bold text-gray-900 mb-6">Add New Job Application</h3>
                        <form onSubmit={handleAddJob} className="space-y-6">
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label className="block text-gray-700 font-medium mb-2">
                                        Company Name <span className="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="company_name"
                                        value={formData.company_name}
                                        onChange={handleFormChange}
                                        required
                                        className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                        placeholder="e.g., Google, Apple"
                                    />
                                </div>
                                <div>
                                    <label className="block text-gray-700 font-medium mb-2">
                                        Position Title <span className="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="position_title"
                                        value={formData.position_title}
                                        onChange={handleFormChange}
                                        required
                                        className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                        placeholder="e.g., Senior Developer"
                                    />
                                </div>
                            </div>
                            <div>
                                <label className="block text-gray-700 font-medium mb-2">
                                    Application Status <span className="text-red-500">*</span>
                                </label>
                                <select
                                    name="application_status"
                                    value={formData.application_status}
                                    onChange={handleFormChange}
                                    required
                                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                >
                                    <option value="applied">Applied</option>
                                    <option value="interviewing">Interviewing</option>
                                    <option value="offered">Offered</option>
                                    <option value="accepted">Accepted</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                            <div className="flex gap-4">
                                <button
                                    type="submit"
                                    disabled={submitting}
                                    className="px-6 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition duration-200 disabled:bg-gray-400"
                                >
                                    {submitting ? 'Saving...' : 'Save Application'}
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setShowForm(false)}
                                    className="px-6 py-2 bg-gray-300 text-gray-800 font-medium rounded-lg hover:bg-gray-400 transition duration-200"
                                >
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                )}

                {/* Job Applications Table */}
                <div className="bg-white rounded-lg shadow-md overflow-hidden">
                    <div className="px-6 py-4 border-b border-gray-200">
                        <h3 className="text-xl font-bold text-gray-900">Your Job Applications</h3>
                    </div>
                    {jobs.length > 0 ? (
                        <div className="overflow-x-auto">
                            <table className="w-full">
                                <thead>
                                    <tr className="bg-gray-50 border-b border-gray-200">
                                        <th className="px-6 py-3 text-left text-sm font-semibold text-gray-900">Company</th>
                                        <th className="px-6 py-3 text-left text-sm font-semibold text-gray-900">Position</th>
                                        <th className="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                                        <th className="px-6 py-3 text-left text-sm font-semibold text-gray-900">Applied Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {jobs.map((job) => (
                                        <tr key={job.id} className="border-b border-gray-200 hover:bg-gray-50 transition">
                                            <td className="px-6 py-4 text-sm text-gray-900 font-medium">{job.company_name}</td>
                                            <td className="px-6 py-4 text-sm text-gray-700">{job.position_title}</td>
                                            <td className="px-6 py-4 text-sm">
                                                {editingJobId === job.id ? (
                                                    <div className="flex items-center gap-2">
                                                        <select
                                                            value={editingStatus}
                                                            onChange={(e) => setEditingStatus(e.target.value)}
                                                            className="px-3 py-1 border rounded text-sm"
                                                        >
                                                            {allowedOptions(job.application_status).map(opt => (
                                                                <option key={opt} value={opt}>{opt.charAt(0).toUpperCase() + opt.slice(1)}</option>
                                                            ))}
                                                        </select>
                                                        <button onClick={() => saveEdit(job.id)} className="px-3 py-1 bg-green-600 text-white rounded text-sm">Save</button>
                                                        <button onClick={cancelEdit} className="px-3 py-1 bg-gray-200 rounded text-sm">Cancel</button>
                                                    </div>
                                                ) : (
                                                    <div className="flex items-center gap-3">
                                                        <span className={`px-3 py-1 rounded-full text-xs font-semibold ${getStatusColor(job.application_status)}`}>
                                                            {job.application_status.charAt(0).toUpperCase() + job.application_status.slice(1)}
                                                        </span>
                                                        <button onClick={() => startEdit(job)} className="text-sm text-indigo-600 hover:underline">Edit</button>
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-6 py-4 text-sm text-gray-600">
                                                {new Date(job.application_date).toLocaleDateString()}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    ) : (
                        <div className="px-6 py-8 text-center">
                            <p className="text-gray-500 text-lg">No job applications yet.</p>
                            <p className="text-gray-400 text-sm mt-2">Start tracking your job search by adding your first application!</p>
                        </div>
                    )}
                </div>
            </main>
        </div>
    );
}

ReactDOM.createRoot(document.getElementById('root')).render(<ProfileDashboard />);
</script>

</body>
</html>
