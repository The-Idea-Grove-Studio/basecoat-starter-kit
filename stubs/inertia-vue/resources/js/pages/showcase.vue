<script setup>
import { Head } from '@inertiajs/vue3';

function openDialog() {
    document.getElementById('showcase-dialog')?.showModal();
}

function closeDialog(event) {
    event.currentTarget.closest('dialog')?.close();
}
</script>

<template>
    <Head title="Component showcase" />

    <div class="space-y-8">
        <header>
            <h1 class="text-2xl font-semibold">Component showcase</h1>
            <p class="text-muted-foreground">Basecoat UI components rendered with the selected style.</p>
        </header>

        <section class="card">
            <header>
                <h2>Button</h2>
                <p>Variants, sizes, and icon buttons.</p>
            </header>
            <section class="flex flex-wrap items-center gap-3">
                <button type="button" class="btn">Primary</button>
                <button type="button" class="btn" data-variant="secondary">Secondary</button>
                <button type="button" class="btn" data-variant="outline">Outline</button>
                <button type="button" class="btn" data-variant="ghost">Ghost</button>
                <button type="button" class="btn" data-variant="link">Link</button>
                <button type="button" class="btn" data-variant="destructive">Destructive</button>
                <button type="button" class="btn" data-size="xs">Extra small</button>
                <button type="button" class="btn" data-size="sm">Small</button>
                <button type="button" class="btn" data-size="lg">Large</button>
                <button type="button" class="btn" data-size="icon" aria-label="Add">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="M12 5v14" /></svg>
                </button>
            </section>
        </section>

        <section class="card">
            <header>
                <h2>Badge</h2>
                <p>Status labels and metadata.</p>
            </header>
            <section class="flex flex-wrap items-center gap-2">
                <span class="badge">Default</span>
                <span class="badge" data-variant="secondary">Secondary</span>
                <span class="badge" data-variant="destructive">Destructive</span>
                <span class="badge" data-variant="outline">Outline</span>
                <span class="badge" data-variant="ghost">Ghost</span>
            </section>
        </section>

        <section class="card">
            <header>
                <h2>Alert</h2>
                <p>Inline feedback messages.</p>
            </header>
            <section class="grid items-start gap-4">
                <div class="alert">
                    <svg class="lucide lucide-circle-check" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" /><path d="m9 12 2 2 4-4" /></svg>
                    <h2>Payment successful</h2>
                    <p>Your payment of $29.99 has been processed. A receipt has been sent to your email address.</p>
                </div>
                <div class="alert" data-variant="destructive">
                    <svg class="lucide lucide-circle-alert" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" /><line x1="12" x2="12" y1="8" y2="12" /><line x1="12" x2="12.01" y1="16" y2="16" /></svg>
                    <h2>Something went wrong</h2>
                    <p>Your session has expired. Please sign in again to continue.</p>
                </div>
            </section>
        </section>

        <section class="card">
            <header>
                <h2>Card</h2>
                <p>Container for related content and actions.</p>
            </header>
            <section>
                <p>Cards compose a header, section, and footer for structured content.</p>
            </section>
            <footer>
                <button type="button" class="btn" data-variant="outline">Cancel</button>
                <button type="button" class="btn">Continue</button>
            </footer>
        </section>

        <section class="card">
            <header>
                <h2>Field</h2>
                <p>Inputs, textareas, selects, checkboxes, radios, and switches.</p>
            </header>
            <section>
                <form class="grid gap-6">
                    <div role="group" aria-label="Text fields" class="fieldset">
                        <fieldset class="fieldset">
                            <legend>Details</legend>
                            <p>Basic form controls with labels and descriptions.</p>
                            <div role="group" aria-label="Field controls">
                                <div role="group" class="field">
                                    <label for="showcase-name">Name</label>
                                    <input id="showcase-name" type="text" placeholder="Pedro Duarte">
                                </div>
                                <div role="group" class="field">
                                    <label for="showcase-bio">Bio</label>
                                    <textarea id="showcase-bio" placeholder="Tell us about yourself"></textarea>
                                    <p id="showcase-bio-description">A short description for your profile.</p>
                                </div>
                                <div role="group" class="field">
                                    <label for="showcase-role">Role</label>
                                    <select id="showcase-role" class="select w-full">
                                        <option value="">Select a role</option>
                                        <option value="admin">Administrator</option>
                                        <option value="editor">Editor</option>
                                        <option value="viewer">Viewer</option>
                                    </select>
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <div role="group" aria-label="Choice controls" class="fieldset">
                        <fieldset class="fieldset">
                            <legend>Preferences</legend>
                            <p>Checkboxes, radio groups, and switches.</p>
                            <div role="group" aria-label="Preference fields">
                                <div role="group" class="field" data-orientation="horizontal">
                                    <input id="showcase-newsletter" type="checkbox">
                                    <label for="showcase-newsletter" class="font-normal">Subscribe to the newsletter</label>
                                </div>

                                <div role="radiogroup" aria-label="Plan">
                                    <div role="group" class="field" data-orientation="horizontal">
                                        <input id="showcase-plan-free" type="radio" name="showcase-plan" value="free" checked>
                                        <label for="showcase-plan-free" class="font-normal">Free plan</label>
                                    </div>
                                    <div role="group" class="field" data-orientation="horizontal">
                                        <input id="showcase-plan-pro" type="radio" name="showcase-plan" value="pro">
                                        <label for="showcase-plan-pro" class="font-normal">Pro plan</label>
                                    </div>
                                </div>

                                <div role="group" class="field" data-orientation="horizontal">
                                    <input id="showcase-notifications" type="checkbox" role="switch">
                                    <label for="showcase-notifications" class="font-normal">Enable notifications</label>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                </form>
            </section>
        </section>

        <section class="card">
            <header>
                <h2>Tabs</h2>
                <p>Switch between related panels.</p>
            </header>
            <section>
                <div class="tabs w-full" id="showcase-tabs">
                    <nav role="tablist" aria-label="Settings" aria-orientation="horizontal" class="w-full">
                        <button type="button" role="tab" id="showcase-tabs-tab-1" aria-controls="showcase-tabs-panel-1" aria-selected="true" tabindex="0">Account</button>
                        <button type="button" role="tab" id="showcase-tabs-tab-2" aria-controls="showcase-tabs-panel-2" aria-selected="false" tabindex="-1">Password</button>
                    </nav>
                    <div role="tabpanel" id="showcase-tabs-panel-1" aria-labelledby="showcase-tabs-tab-1" tabindex="0">
                        <div class="card">
                            <header>
                                <h2>Account</h2>
                                <p>Make changes to your account here.</p>
                            </header>
                            <section>
                                <div role="group" class="field">
                                    <label for="showcase-tabs-name">Name</label>
                                    <input id="showcase-tabs-name" type="text" value="Pedro Duarte">
                                </div>
                            </section>
                        </div>
                    </div>
                    <div role="tabpanel" id="showcase-tabs-panel-2" aria-labelledby="showcase-tabs-tab-2" tabindex="0" hidden>
                        <div class="card">
                            <header>
                                <h2>Password</h2>
                                <p>Change your password here.</p>
                            </header>
                            <section>
                                <div role="group" class="field">
                                    <label for="showcase-tabs-password">Current password</label>
                                    <input id="showcase-tabs-password" type="password">
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </section>
        </section>

        <section class="card">
            <header>
                <h2>Table</h2>
                <p>Tabular data with headers and captions.</p>
            </header>
            <section>
                <div class="table-container">
                    <table class="table">
                        <caption>A list of your recent invoices.</caption>
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Status</th>
                                <th>Method</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="font-medium">INV001</td>
                                <td>Paid</td>
                                <td>Credit Card</td>
                                <td class="text-end">$250.00</td>
                            </tr>
                            <tr>
                                <td class="font-medium">INV002</td>
                                <td>Pending</td>
                                <td>PayPal</td>
                                <td class="text-end">$150.00</td>
                            </tr>
                            <tr>
                                <td class="font-medium">INV003</td>
                                <td>Unpaid</td>
                                <td>Bank Transfer</td>
                                <td class="text-end">$350.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </section>

        <section class="card">
            <header>
                <h2>Dialog</h2>
                <p>Native modal dialogs with Basecoat styling.</p>
            </header>
            <section>
                <button type="button" class="btn" data-variant="outline" @click="openDialog">Open Dialog</button>
                <dialog id="showcase-dialog" class="dialog" aria-labelledby="showcase-dialog-title" aria-describedby="showcase-dialog-description" @click.self="closeDialog">
                    <div class="sm:max-w-sm">
                        <header>
                            <h2 id="showcase-dialog-title">Edit profile</h2>
                            <p id="showcase-dialog-description">Make changes to your profile here. Click save when you're done.</p>
                        </header>
                        <section>
                            <form class="grid gap-4">
                                <div class="grid gap-3">
                                    <label class="label" for="showcase-dialog-name">Name</label>
                                    <input class="input" type="text" value="Pedro Duarte" id="showcase-dialog-name" autofocus>
                                </div>
                                <div class="grid gap-3">
                                    <label class="label" for="showcase-dialog-username">Username</label>
                                    <input class="input" type="text" value="@peduarte" id="showcase-dialog-username">
                                </div>
                            </form>
                        </section>
                        <footer>
                            <button type="button" class="btn" data-variant="outline" @click="closeDialog">Cancel</button>
                            <button type="button" class="btn" @click="closeDialog">Save changes</button>
                        </footer>
                        <button type="button" class="btn" data-variant="ghost" data-size="icon-sm" aria-label="Close dialog" @click="closeDialog"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg></button>
                    </div>
                </dialog>
            </section>
        </section>

        <section class="card">
            <header>
                <h2>Dropdown Menu</h2>
                <p>Keyboard accessible menus.</p>
            </header>
            <section>
                <div id="showcase-dropdown" class="dropdown-menu">
                    <button type="button" id="showcase-dropdown-trigger" aria-haspopup="menu" aria-controls="showcase-dropdown-menu" aria-expanded="false" class="btn" data-variant="outline">Open</button>
                    <div id="showcase-dropdown-popover" data-popover aria-hidden="true" class="w-40">
                        <div role="menu" id="showcase-dropdown-menu" aria-labelledby="showcase-dropdown-trigger">
                            <div role="group" aria-labelledby="showcase-dropdown-account">
                                <div data-group-label aria-hidden="true" id="showcase-dropdown-account">My Account</div>
                                <div role="menuitem"><span>Profile</span><kbd>⇧⌘P</kbd></div>
                                <div role="menuitem"><span>Billing</span><kbd>⌘B</kbd></div>
                                <div role="menuitem"><span>Settings</span><kbd>⌘S</kbd></div>
                            </div>
                            <hr role="separator" />
                            <div role="group">
                                <div role="menuitem">GitHub</div>
                                <div role="menuitem">Support</div>
                                <div role="menuitem" aria-disabled="true">API</div>
                            </div>
                            <hr role="separator" />
                            <div role="group">
                                <div role="menuitem"><span>Log out</span><kbd>⇧⌘Q</kbd></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>

        <section class="card">
            <header>
                <h2>Tooltip</h2>
                <p>Short labels shown on hover and focus.</p>
            </header>
            <section class="flex flex-wrap items-center gap-3">
                <button type="button" class="btn" data-tooltip="This is a tooltip" data-side="top" data-variant="outline">Hover me</button>
                <button type="button" class="btn" data-tooltip="Another tooltip" data-side="bottom" data-variant="outline">Bottom tooltip</button>
            </section>
        </section>
    </div>
</template>
