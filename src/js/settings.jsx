import { __ } from '@wordpress/i18n';
import '../css/common.css';
import Header from './components/Header';
import AISettings from './components/AISettings';
import AutopilotSettings from './components/AutopilotSettings';

function SettingsApp() {
    return (
        <>
            <Header
                heading={__('Settings', 'content-forge')}
                videoKey="ai-settings"
            />
            <div className="cforge-bg-white cforge-min-h-screen">
                <AISettings />
                <AutopilotSettings />
            </div>
        </>
    );
}

const container = document.getElementById('cforge-settings-app');
if (container) {
    const { createRoot } = require('react-dom/client');
    const root = createRoot(container);
    root.render(<SettingsApp />);
}
