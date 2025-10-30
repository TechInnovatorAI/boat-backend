<x-admin-layout>
    <div class="container">
        <h1 class="text-2xl font-bold mb-4">Edit Regulation</h1>
        <div id="regulation-app"></div>

        <script>
            const regulationId = @json($regulationId);
            const languageId = 1;

            async function fetchData() {
                const res = await fetch(`/regulations/api/regulations/${regulationId}`);
                const data = await res.json();
                renderNodes(data.structure, document.getElementById('regulation-app'));
            }

            function renderNodes(nodes, container) {
                container.innerHTML = '';
                nodes.forEach(node => container.appendChild(renderNode(node)));
            }

            function renderNode(node) {
                const wrapper = document.createElement('div');
                wrapper.className = 'border p-4 rounded mb-2';

                const referenceInput = document.createElement('input');
                referenceInput.value = node.texts[0]?.reference || '';
                referenceInput.className = 'border p-1 mr-2';

                const textInput = document.createElement('textarea');
                textInput.value = node.texts[0]?.text || '';
                textInput.className = 'border p-1 w-full mt-2';

                const saveBtn = document.createElement('button');
                saveBtn.textContent = 'Save';
                saveBtn.className = 'bg-blue-500 text-white px-3 py-1 rounded mt-2';
                saveBtn.onclick = async () => {
                    await fetch(`/api/regulation-texts/${node.id}`, {
                        method: 'PUT',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({
                            reference: referenceInput.value,
                            text: textInput.value
                        })
                    });
                    alert('Saved!');
                };

                const addChildBtn = document.createElement('button');
                addChildBtn.textContent = 'Add Child Clause';
                addChildBtn.className = 'bg-green-500 text-white px-3 py-1 rounded mt-2 ml-2';
                addChildBtn.onclick = async () => {
                    await fetch(`/api/regulation-texts`, {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({
                            regulation_id: regulationId,
                            language_id: languageId,
                            parent_id: node.id,
                            reference: 'New Ref',
                            text: 'New clause text'
                        })
                    });
                    fetchData(); // refresh the structure
                };

                wrapper.append(referenceInput, textInput, saveBtn, addChildBtn);

                if (node.children.length) {
                    const childContainer = document.createElement('div');
                    childContainer.className = 'ml-6 mt-2';
                    node.children.forEach(child => childContainer.appendChild(renderNode(child)));
                    wrapper.appendChild(childContainer);
                }

                return wrapper;
            }

            fetchData();
        </script>
    </div>
</x-admin-layout>
