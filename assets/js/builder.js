// Provice Page Builder - Main Builder Interface

const ProvidePBBuilder = window.ProvidePBBuilder || {};

(function() {
    'use strict';

    class PageBuilder {
        constructor() {
            this.postId = ProvidePBBuilder.post_id;
            this.restUrl = ProvidePBBuilder.rest_url;
            this.nonce = ProvidePBBuilder.nonce;
            this.elements = [];
            this.selectedElement = null;
            this.history = [];
            this.historyIndex = -1;
            this.init();
        }

        init() {
            this.setupEventListeners();
            this.loadPageData();
            this.setupDragAndDrop();
        }

        setupEventListeners() {
            document.addEventListener('click', (e) => this.handleClick(e));
            document.addEventListener('dragover', (e) => this.handleDragOver(e));
            document.addEventListener('drop', (e) => this.handleDrop(e));
        }

        loadPageData() {
            fetch(`${this.restUrl}pages/${this.postId}`, {
                method: 'GET',
                headers: {
                    'X-WP-Nonce': this.nonce,
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.elements = data.data.elements || [];
                    this.render();
                }
            })
            .catch(error => console.error('Error loading page:', error));
        }

        savePageData() {
            const data = {
                elements: this.elements,
                timestamp: new Date().toISOString(),
            };

            fetch(`${this.restUrl}pages/${this.postId}`, {
                method: 'POST',
                headers: {
                    'X-WP-Nonce': this.nonce,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Page saved successfully');
                }
            })
            .catch(error => console.error('Error saving page:', error));
        }

        handleClick(e) {
            if (e.target.closest('.ppb-element')) {
                this.selectElement(e.target.closest('.ppb-element'));
            }
        }

        handleDragOver(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'copy';
        }

        handleDrop(e) {
            e.preventDefault();
            const widgetId = e.dataTransfer.getData('widgetId');
            this.addElement(widgetId);
        }

        selectElement(element) {
            if (this.selectedElement) {
                this.selectedElement.classList.remove('selected');
            }
            element.classList.add('selected');
            this.selectedElement = element;
            this.showElementSettings(element);
        }

        addElement(widgetId) {
            const element = {
                id: 'element-' + Date.now(),
                type: widgetId,
                props: {},
                children: [],
            };
            this.elements.push(element);
            this.addToHistory();
            this.render();
        }

        removeElement(elementId) {
            this.elements = this.elements.filter(el => el.id !== elementId);
            this.addToHistory();
            this.render();
        }

        updateElement(elementId, props) {
            const element = this.findElement(elementId);
            if (element) {
                element.props = { ...element.props, ...props };
                this.addToHistory();
                this.savePageData();
                this.render();
            }
        }

        findElement(elementId) {
            return this.elements.find(el => el.id === elementId);
        }

        undo() {
            if (this.historyIndex > 0) {
                this.historyIndex--;
                this.elements = JSON.parse(JSON.stringify(this.history[this.historyIndex]));
                this.render();
            }
        }

        redo() {
            if (this.historyIndex < this.history.length - 1) {
                this.historyIndex++;
                this.elements = JSON.parse(JSON.stringify(this.history[this.historyIndex]));
                this.render();
            }
        }

        addToHistory() {
            this.history = this.history.slice(0, this.historyIndex + 1);
            this.history.push(JSON.parse(JSON.stringify(this.elements)));
            this.historyIndex++;
        }

        showElementSettings(element) {
            // Show element settings panel
        }

        setupDragAndDrop() {
            // Setup drag and drop functionality
        }

        render() {
            // Render the page builder interface
        }
    }

    // Initialize on document ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            new PageBuilder();
        });
    } else {
        new PageBuilder();
    }
})();