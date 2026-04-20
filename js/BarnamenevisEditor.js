/**
 * BarnamenevisEditor - Professional Programmer Code Editor
 * A specialized code editor for programmers with syntax highlighting and advanced features
 */

class BarnamenevisEditor {
    constructor(containerId, options = {}) {
        this.containerId = containerId;
        this.options = {
            mode: 'javascript',
            theme: 'monokai',
            lineNumbers: true,
            lineWrapping: false,
            indentUnit: 4,
            tabSize: 4,
            indentWithTabs: false,
            matchBrackets: true,
            autoCloseBrackets: true,
            foldGutter: true,
            gutters: ["CodeMirror-linenumbers", "CodeMirror-foldgutter"],
            height: '400px',
            ...options
        };
        
        this.editor = null;
        this.init();
    }
    
    init() {
        console.log('Initializing BarnamenevisEditor...');
        
        const container = document.getElementById(this.containerId);
        if (!container) {
            console.error(`Container with ID '${this.containerId}' not found`);
            return;
        }
        
        this.createEditor(container);
    }
    
    createEditor(container) {
        // Create editor container
        const editorContainer = document.createElement('div');
        editorContainer.style.border = '1px solid #ddd';
        editorContainer.style.borderRadius = '4px';
        editorContainer.style.overflow = 'hidden';
        
        // Create toolbar
        const toolbar = this.createToolbar();
        
        // Create textarea for CodeMirror
        const textarea = document.createElement('textarea');
        textarea.id = 'barnamenevis-code';
        textarea.value = this.options.value || this.getDefaultCode();
        
        editorContainer.appendChild(toolbar);
        editorContainer.appendChild(textarea);
        
        // Replace original container content
        container.innerHTML = '';
        container.appendChild(editorContainer);
        
        // Initialize CodeMirror
        this.initializeCodeMirror(textarea);
    }
    
    createToolbar() {
        const toolbar = document.createElement('div');
        toolbar.className = 'barnamenevis-toolbar';
        toolbar.style.cssText = `
            background: #2d3748;
            padding: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #4a5568;
        `;
        
        // Language selector
        const languageSelect = this.createLanguageSelector();
        
        // Theme selector
        const themeSelect = this.createThemeSelector();
        
        // Action buttons
        const searchBtn = this.createToolbarButton('Search', 'fa-search');
        const formatBtn = this.createToolbarButton('Format', 'fa-indent');
        const commentBtn = this.createToolbarButton('Comment', 'fa-comment');
        const foldBtn = this.createToolbarButton('Fold', 'fa-compress');
        
        toolbar.appendChild(languageSelect);
        toolbar.appendChild(themeSelect);
        toolbar.appendChild(searchBtn);
        toolbar.appendChild(formatBtn);
        toolbar.appendChild(commentBtn);
        toolbar.appendChild(foldBtn);
        
        return toolbar;
    }
    
    createLanguageSelector() {
        const select = document.createElement('select');
        select.style.cssText = `
            background: #4a5568;
            color: white;
            border: 1px solid #718096;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        `;
        select.innerHTML = `
            <option value="javascript">JavaScript</option>
            <option value="php">PHP</option>
            <option value="python">Python</option>
            <option value="xml">HTML/XML</option>
            <option value="css">CSS</option>
            <option value="sql">SQL</option>
            <option value="clike">C/C++/Java/C#</option>
            <option value="text">Plain Text</option>
        `;
        
        select.addEventListener('change', () => {
            if (this.editor) {
                this.editor.setOption('mode', select.value);
            }
        });
        
        return select;
    }
    
    createThemeSelector() {
        const select = document.createElement('select');
        select.style.cssText = `
            background: #4a5568;
            color: white;
            border: 1px solid #718096;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        `;
        select.innerHTML = `
            <option value="monokai">Monokai (Dark)</option>
            <option value="default">Default (Light)</option>
        `;
        
        select.addEventListener('change', () => {
            if (this.editor) {
                this.editor.setOption('theme', select.value);
            }
        });
        
        return select;
    }
    
    createToolbarButton(title, iconClass) {
        const button = document.createElement('button');
        button.textContent = title;
        button.title = title;
        button.style.cssText = `
            background: #4a5568;
            color: white;
            border: 1px solid #718096;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: background 0.2s;
        `;
        
        button.addEventListener('mouseenter', () => {
            button.style.background = '#718096';
        });
        
        button.addEventListener('mouseleave', () => {
            button.style.background = '#4a5568';
        });
        
        // Add button functionality
        this.addButtonFunctionality(button, title);
        
        return button;
    }
    
    addButtonFunctionality(button, title) {
        button.addEventListener('click', () => {
            if (!this.editor) return;
            
            switch(title) {
                case 'Search':
                    this.execCommand('findPersistent');
                    break;
                case 'Format':
                    this.formatCode();
                    break;
                case 'Comment':
                    this.execCommand('toggleComment');
                    break;
                case 'Fold':
                    this.editor.execCommand('foldAll');
                    break;
            }
        });
    }
    
    initializeCodeMirror(textarea) {
        // Check if CodeMirror is loaded
        if (typeof CodeMirror === 'undefined') {
            console.error('CodeMirror is not loaded');
            return;
        }
        
        const editorOptions = {
            ...this.options,
            extraKeys: {
                "Ctrl-F": "findPersistent",
                "Ctrl-H": "replace",
                "Ctrl-/": "toggleComment",
                "F11": (cm) => {
                    cm.setOption("fullScreen", !cm.getOption("fullScreen"));
                },
                "Esc": (cm) => {
                    if (cm.getOption("fullScreen")) {
                        cm.setOption("fullScreen", false);
                    }
                }
            }
        };
        
        this.editor = CodeMirror.fromTextArea(textarea, editorOptions);
        
        // Set initial height
        this.editor.setSize(null, this.options.height);
        
        // Make editor globally accessible
        window.barnamenevisEditor = this.editor;
        
        console.log('BarnamenevisEditor initialized successfully');
    }
    
    getDefaultCode() {
        return `// Welcome to BarnamenevisEditor - Programmer Code Editor
// Enter your code here...

function helloWorld() {
    console.log("Hello, Programmer!");
    return "Welcome to BarnamenevisEditor";
}

// Features:
// - Syntax highlighting for multiple languages
// - Line numbers
// - Code folding
// - Search and replace
// - Auto brackets
// - Multiple themes
// - Professional dark/light modes

helloWorld();`;
    }
    
    execCommand(command) {
        if (!this.editor) return;
        
        if (typeof this.editor[command] === 'function') {
            this.editor[command]();
        } else {
            this.editor.execCommand(command);
        }
    }
    
    formatCode() {
        if (!this.editor) return;
        
        const range = this.editor.getSelection();
        if (range) {
            // Simple formatting - indent properly
            const lines = range.split('\n');
            const formatted = lines.map(line => {
                const trimmed = line.trim();
                if (trimmed) {
                    return '    ' + trimmed;
                }
                return '';
            }).join('\n');
            this.editor.replaceSelection(formatted);
        }
    }
    
    getValue() {
        return this.editor ? this.editor.getValue() : '';
    }
    
    setValue(value) {
        if (this.editor) {
            this.editor.setValue(value);
        }
    }
    
    setMode(mode) {
        if (this.editor) {
            this.editor.setOption('mode', mode);
        }
    }
    
    setTheme(theme) {
        if (this.editor) {
            this.editor.setOption('theme', theme);
        }
    }
    
    destroy() {
        if (this.editor) {
            this.editor.toTextArea();
            this.editor = null;
        }
    }
}

// Auto-initialize function for backward compatibility
window.initBarnamenevisEditor = function(containerId, options = {}) {
    return new BarnamenevisEditor(containerId, options);
};

// DOM ready initialization
document.addEventListener('DOMContentLoaded', function() {
    // Auto-initialize if there's a container with id 'ckeditor'
    const container = document.getElementById('ckeditor');
    if (container && !container.hasAttribute('data-barnamenevis-initialized')) {
        container.setAttribute('data-barnamenevis-initialized', 'true');
        new BarnamenevisEditor('ckeditor');
    }
});
